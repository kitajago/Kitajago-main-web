<?php

namespace Tests\Feature;

use App\Livewire\Features\Participant\Checkout\Index;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class DuitkuPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_reuses_invoice_and_only_a_valid_matching_success_enrolls_once(): void
    {
        config(['services.duitku.key' => 'testing', 'services.duitku.merchant' => 'DS1']);
        $paymentUrl = 'https://example.org/pay/test';
        Http::fake(['api-sandbox.duitku.com/*' => Http::response(['statusCode' => '00', 'reference' => 'REF1', 'paymentUrl' => $paymentUrl])]);
        $participant = User::factory()->create(['role' => 'participant']);
        $course = Course::factory()->create(['status' => 'active', 'price' => 245000]);
        $batch = Batch::factory()->upcoming()->for($course)->create(['quota' => 1]);
        foreach ([1, 2] as $attempt) {
            Livewire::actingAs($participant)->test(Index::class, ['batch' => $batch])->set('accepted', true)->call('checkout')->assertRedirect($paymentUrl);
        }
        Http::assertSentCount(1);
        $order = Order::sole();
        $payload = ['merchantCode' => 'DS1', 'amount' => (string) $order->amount, 'merchantOrderId' => $order->reference(), 'reference' => 'REF1', 'paymentCode' => 'VA', 'resultCode' => '00'];
        $payload['signature'] = hash_hmac('sha256', implode('', $payload), 'testing');
        $url = route('duitku.callback');
        $this->post($url, array_merge($payload, ['signature' => str_repeat('0', 64)]))->assertForbidden();
        $this->assertSame('pending', $order->fresh()->status);
        $this->post($url, $payload)->assertOk();
        $this->post($url, $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame(1, $batch->students()->count());
    }
}
