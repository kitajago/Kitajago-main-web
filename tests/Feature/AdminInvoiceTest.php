<?php

namespace Tests\Feature;

use App\Livewire\Features\Admin\Invoice\Form;
use App\Livewire\Features\Admin\Invoice\Index;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class AdminInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_open_invoice_pages(): void
    {
        $invoice = Invoice::factory()->withItem()->create();

        $this->get(route('admin.invoice.index'))->assertRedirect(route('login'));

        foreach (['participant', 'operator', 'teacher'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get(route('admin.invoice.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.invoice.show', $invoice))->assertForbidden();
            $this->actingAs($user)->get(route('admin.invoice.pdf', $invoice))->assertForbidden();
        }
    }

    public function test_admin_creates_invoice_with_items_discount_and_monthly_number(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Invoice::factory()->create(['number' => 'KJ/2027/01/004']);
        Invoice::factory()->create(['number' => 'KJ/2026/12/009']);

        Livewire::actingAs($admin)->test(Form::class)
            ->set('clientName', 'Salsabila Ratu Adzakira')
            ->set('clientNote', 'Peserta Program UTBK')
            ->set('issuedOn', '2027-01-15')
            ->set('discount', 100_000)
            ->set('items.0.name', 'Paket Belajar UTBK - 8 Sesi')
            ->set('items.0.notes', "Record belajar\n\n  Konsultasi data UTBK  ")
            ->set('items.0.quantity', 8)
            ->set('items.0.unitPrice', 150_000)
            ->call('addItem')
            ->set('items.1.name', 'Modul cetak')
            ->set('items.1.quantity', 1)
            ->set('items.1.unitPrice', 50_000)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.invoice.index'));

        $invoice = Invoice::where('client_name', 'Salsabila Ratu Adzakira')->firstOrFail();
        $this->assertSame('KJ/2027/01/005', $invoice->number);
        $this->assertSame($admin->id, $invoice->created_by);
        $this->assertSame(1_250_000, $invoice->subtotal());
        $this->assertSame(1_150_000, $invoice->total());
        $this->assertSame(['Record belajar', 'Konsultasi data UTBK'], $invoice->items->first()->notes);
    }

    public function test_discount_cannot_exceed_subtotal_and_items_are_required(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(Form::class)
            ->set('clientName', 'Klien')
            ->set('items.0.name', '')
            ->set('items.0.unitPrice', 10_000)
            ->set('discount', 20_000)
            ->call('save')
            ->assertHasErrors(['discount', 'items.0.name']);

        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_clearing_discount_field_counts_as_no_discount(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(Form::class)
            ->set('clientName', 'Klien')
            ->set('items.0.name', 'Sesi privat')
            ->set('items.0.unitPrice', 100_000)
            ->set('discount', '')
            ->assertOk()
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(0, Invoice::firstOrFail()->discount);
    }

    public function test_selecting_participant_fills_client_name_and_rejects_non_participants(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $participant = User::factory()->create(['role' => 'participant', 'name' => 'Rina Peserta']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        Livewire::actingAs($admin)->test(Form::class)
            ->set('userId', $participant->id)
            ->assertSet('clientName', 'Rina Peserta')
            ->set('userId', $teacher->id)
            ->set('items.0.name', 'Sesi privat')
            ->call('save')
            ->assertHasErrors('userId');
    }

    public function test_editing_keeps_number_and_replaces_items(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $invoice = Invoice::factory()->withItem()->create(['number' => 'KJ/2027/01/001']);

        Livewire::actingAs($admin)->test(Form::class, ['invoice' => $invoice])
            ->assertSet('items.0.name', 'Paket Belajar UTBK')
            ->set('items.0.quantity', 2)
            ->set('status', 'paid')
            ->call('save')
            ->assertHasNoErrors();

        $invoice->refresh();
        $this->assertSame('KJ/2027/01/001', $invoice->number);
        $this->assertSame(300_000, $invoice->total());
        $this->assertCount(1, $invoice->items);
        $this->assertNotNull($invoice->paid_at);
    }

    public function test_admin_marks_invoice_paid_unpaid_and_deletes_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $invoice = Invoice::factory()->withItem()->create();

        $component = Livewire::actingAs($admin)->test(Index::class)->call('markPaid', $invoice->uuid);
        $this->assertTrue($invoice->refresh()->isPaid());

        $component->call('markUnpaid', $invoice->uuid);
        $this->assertFalse($invoice->refresh()->isPaid());
        $this->assertNull($invoice->paid_at);

        $component->call('delete', $invoice->uuid);
        $this->assertModelMissing($invoice);
        $this->assertDatabaseCount('invoice_items', 0);
    }

    public function test_settings_and_signature_are_saved_and_shown_on_document(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $invoice = Invoice::factory()->withItem()->create(['terms' => "Bayar sebelum sesi.\nKirim bukti transfer."]);

        Livewire::actingAs($admin)->test(Index::class)
            ->set('settings.invoice_bank', 'BCA')
            ->set('settings.invoice_account_number', '1234567890')
            ->set('settings.invoice_account_name', 'Kita Jago')
            ->set('signature', UploadedFile::fake()->image('ttd.png'))
            ->call('saveSettings')
            ->assertHasNoErrors();

        $path = DB::table('portal_settings')->where('key', 'invoice_signature_path')->value('value');
        Storage::disk('local')->assertExists($path);

        $this->actingAs($admin)->get(route('admin.invoice.show', $invoice))
            ->assertOk()
            ->assertSee($invoice->number)
            ->assertSee('1234567890')
            ->assertSee('Rp1.200.000')
            ->assertSee('Satu juta dua ratus ribu rupiah')
            ->assertSee('BELUM DIBAYAR')
            ->assertSee('Kirim bukti transfer.')
            ->assertSee('data:image/png;base64,', false);
    }

    public function test_admin_downloads_invoice_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $invoice = Invoice::factory()->withItem()->paid()->create(['number' => 'KJ/2027/01/001', 'client_name' => 'Ratu Salsabila']);

        $response = $this->actingAs($admin)->get(route('admin.invoice.pdf', $invoice));

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('Invoice_KJ-2027-01-001_ratu_salsabila.pdf', $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_invoice_urls_use_uuid_instead_of_numeric_id(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $invoice = Invoice::factory()->withItem()->create();

        $this->assertTrue(Str::isUuid($invoice->uuid));
        $this->assertSame(url('/admin/invoice/'.$invoice->uuid), route('admin.invoice.show', $invoice));

        $this->actingAs($admin)->get('/admin/invoice/'.$invoice->uuid)->assertOk();
        $this->actingAs($admin)->get('/admin/invoice/'.$invoice->id)->assertNotFound();
        $this->actingAs($admin)->get('/admin/invoice/'.$invoice->id.'/pdf')->assertNotFound();
    }

    public function test_amounts_are_spelled_out_in_indonesian(): void
    {
        $this->assertSame('nol', Invoice::spellOut(0));
        $this->assertSame('sebelas', Invoice::spellOut(11));
        $this->assertSame('seratus lima belas', Invoice::spellOut(115));
        $this->assertSame('seribu dua puluh', Invoice::spellOut(1020));
        $this->assertSame('satu juta seratus ribu', Invoice::spellOut(1_100_000));
        $this->assertSame('dua miliar tiga ratus juta', Invoice::spellOut(2_300_000_000));
    }
}
