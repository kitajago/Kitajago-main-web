<?php

namespace Tests\Feature;

use App\Livewire\Features\Admin\Order\Index as PaymentSettings;
use App\Livewire\Features\Admin\Report\Index as Reports;
use App\Livewire\Features\Operator\Order\Index as ManageOrders;
use App\Livewire\Features\Participant\Checkout\Index as Checkout;
use App\Livewire\Features\Participant\Order\Show;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EnrollmentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private Batch $batch;

    private User $participant;

    private User $operator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->participant = User::factory()->create(['role' => 'participant']);
        $this->operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['status' => 'active', 'price' => 245000]);
        $this->batch = Batch::factory()->upcoming()->for($course)->create(['quota' => 1]);
    }

    public function test_manual_confirmation_grants_access_once_at_the_original_price(): void
    {
        $this->get(route('landing'))->assertDontSee($this->batch->name);
        $this->actingAs($this->participant)->get(route('participant.checkout.index', $this->batch))->assertOk()->assertSee('245.000');
        Livewire::test(Checkout::class, ['batch' => $this->batch])->call('checkout')->assertHasErrors('accepted')
            ->set('accepted', true)->call('checkout')->assertHasNoErrors();
        $order = Order::sole();
        $this->assertSame('pending', $order->status);
        $this->assertSame(0, $this->batch->students()->count());
        $this->get(route('participant.class-detail.index', $this->batch))->assertNotFound();
        $this->get(route('participant.payment-status.index', $order))->assertOk()->assertSee($order->reference())->assertSee('Menunggu konfirmasi');
        $this->get(route('learning.invoice', $order))->assertOk()->assertSee('245.000');
        $this->batch->course->update(['price' => 900000]);
        Livewire::test(Checkout::class, ['batch' => $this->batch])->set('accepted', true)->call('checkout')->assertHasNoErrors();
        $this->assertDatabaseCount('orders', 1);
        Livewire::actingAs($this->operator)->test(ManageOrders::class)->call('detail', $order->id)
            ->call('confirm', $order->id)->call('confirm', $order->id)->assertHasNoErrors();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'amount' => 245000, 'status' => 'paid', 'confirmed_by' => $this->operator->id]);
        $this->assertSame(1, $this->batch->students()->count());
        $this->actingAs($this->participant)->get(route('participant.class-detail.index', $this->batch))->assertOk()->assertSee($this->batch->name);
        $this->get(route('participant.order.index'))->assertOk()->assertSee('245.000');
    }

    public function test_cancellation_and_expiration_release_the_last_seat_without_granting_access(): void
    {
        $other = User::factory()->create(['role' => 'participant']);
        $first = Order::reserve($this->participant, $this->batch->id);
        Livewire::actingAs($other)->test(Checkout::class, ['batch' => $this->batch])->set('accepted', true)->call('checkout')->assertHasErrors('batch');
        $this->get(route('participant.order.show', $first))->assertNotFound();
        $this->get(route('participant.payment-status.index', $first))->assertNotFound();
        $this->get(route('learning.invoice', $first))->assertForbidden();
        Livewire::actingAs($this->participant)->test(Show::class, ['order' => $first])->call('cancel')->assertSee('Dibatalkan');
        $second = Order::reserve($other, $this->batch->id);
        $this->travel(25)->hours();
        Livewire::actingAs($this->operator)->test(ManageOrders::class)->call('confirm', $second->id)->assertHasErrors('order');
        $this->assertSame('expired', $second->effectiveStatus());
        $this->assertSame(1, $this->batch->availableSeats());
        $this->assertSame(0, $this->batch->students()->count());
    }

    public function test_draft_completed_and_already_enrolled_batches_reject_checkout(): void
    {
        $this->batch->course->update(['status' => 'draft']);
        $this->get(route('landing'))->assertDontSee($this->batch->name);
        $checkout = Livewire::actingAs($this->participant)->test(Checkout::class, ['batch' => $this->batch])->set('accepted', true);
        $checkout->call('checkout')->assertHasErrors('batch');
        $this->batch->course->update(['status' => 'active']);
        $this->batch->update(['status' => 'completed']);
        $checkout->call('checkout')->assertHasErrors('batch');
        $this->batch->update(['status' => 'active']);
        $this->batch->students()->attach($this->participant);
        $checkout->call('checkout')->assertHasErrors('batch');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_promo_and_payment_instructions_use_admin_settings_and_reporting_uses_paid_amount(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Livewire::actingAs($admin)->test(PaymentSettings::class)->set('instructions', 'Hubungi bendahara sebelum transfer.')
            ->set('promoCode', 'Belajar')->set('discount', 45000)->call('saveSettings')->assertHasNoErrors();
        Livewire::actingAs($this->participant)->test(Checkout::class, ['batch' => $this->batch])->assertSee('Hubungi bendahara')
            ->set('accepted', true)->set('promoCode', 'salah')->call('checkout')->assertHasErrors('promoCode')
            ->set('promoCode', 'belajar')->call('checkout')->assertHasNoErrors();
        $order = Order::sole();
        $this->assertSame(200000, $order->amount);
        Livewire::actingAs($admin)->test(Reports::class)->assertDontSee('200.000');
        $order->confirm($admin);
        Livewire::test(Reports::class)->assertSee('200.000')->set('start', now('Asia/Jakarta')->addDay()->toDateString())->assertDontSee('200.000')->call('export')->assertFileDownloaded('laporan-batch.csv');
        Livewire::actingAs($this->operator)->test(ManageOrders::class)->call('saveSettings')->assertForbidden();
    }

    public function test_free_classes_enroll_immediately_and_completed_classes_have_printable_certificates(): void
    {
        $this->batch->update(['price' => 0]);
        $order = Order::reserve($this->participant, $this->batch->id);
        $this->assertSame('paid', $order->status);
        $this->actingAs($this->participant)->get(route('learning.certificate', $this->batch))->assertForbidden();
        $this->batch->update(['status' => 'completed']);
        $this->get(route('participant.completed-class.index'))->assertOk()->assertSee($this->batch->name);
        $this->get(route('learning.certificate', $this->batch))->assertOk()->assertSee($this->participant->name);
        $this->get(route('learning.transcript'))->assertOk()->assertSee($this->batch->name);
    }
}
