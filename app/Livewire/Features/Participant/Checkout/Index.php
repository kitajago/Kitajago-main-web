<?php

namespace App\Livewire\Features\Participant\Checkout;

use App\Models\Batch;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Component;

class Index extends Component
{
    public ?Batch $batch = null;

    public bool $accepted = false;

    public string $promoCode = '';

    public function mount(?Batch $batch = null): void
    {
        $this->batch = $batch?->exists ? $batch : null;
    }

    public function checkout(): void
    {
        $this->validate(['accepted' => ['accepted'], 'promoCode' => ['nullable', 'string', 'max:60']]);
        abort_unless($this->batch, 404);
        $order = Order::reserve(auth()->user(), $this->batch->id, $this->promoCode);
        if ($order->amount > 0 && filled(config('services.duitku.key'))) {
            $this->redirect($order->duitku_payment_url ?? $this->createInvoice($order));

            return;
        }

        $this->redirectRoute('participant.payment-status.index', ['order' => $order->id]);
    }

    private function createInvoice(Order $order): string
    {
        $merchant = config('services.duitku.merchant');
        $timestamp = (string) now()->getTimestampMs();
        $body = json_encode([
            'paymentAmount' => $order->amount,
            'merchantOrderId' => $order->reference(),
            'productDetails' => $order->course_name,
            'email' => $order->user->email,
            'customerVaName' => $order->user->name,
            'returnUrl' => route('participant.payment-status.index', $order),
            'callbackUrl' => route('duitku.callback'),
            'expiryPeriod' => max(1, (int) now()->diffInMinutes($order->expires_at)),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $signature = hash_hmac('sha256', $merchant.$timestamp.hash('sha256', $body), config('services.duitku.key'));
        $error = ValidationException::withMessages(['payment' => 'Halaman pembayaran belum tersedia. Coba lagi atau hubungi tim Kitajago.']);
        try {
            $response = Http::timeout(12)->withHeaders([
                'x-duitku-merchantcode' => $merchant,
                'x-duitku-timestamp' => $timestamp,
                'x-duitku-signature-version' => '2',
                'x-duitku-signature' => $signature,
            ])->withBody($body)->post('https://api-sandbox.duitku.com/api/merchant/createInvoice');
        } catch (ConnectionException) {
            throw $error;
        }

        $url = $response->json('paymentUrl');
        if (! $response->successful() || $response->json('statusCode') !== '00' || ! is_string($url) || parse_url($url, PHP_URL_SCHEME) !== 'https' || ! filled($response->json('reference'))) {
            throw $error;
        }

        $order->duitku_reference = $response->json('reference');
        $order->duitku_payment_url = $url;
        $order->save();

        return $url;
    }

    public function render(): View
    {
        return view('livewire.features.participant.checkout.index', [
            'instructions' => DB::table('portal_settings')->where('key', 'payment_instructions')->value('value'),
        ])->layout('layouts.participant', ['title' => 'Checkout Kelas | Kitajago']);
    }
}
