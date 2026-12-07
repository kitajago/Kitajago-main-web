<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DuitkuPaymentController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $key = config('services.duitku.key');
        abort_unless(filled($key), 503);
        $data = $request->validate([
            'merchantCode' => 'required|string',
            'amount' => 'required|integer|min:1',
            'merchantOrderId' => 'required|string',
            'reference' => 'required|string',
            'paymentCode' => 'required|string',
            'resultCode' => 'required|in:00,01',
            'publisherOrderId' => 'nullable|string',
            'signature' => 'required|string|size:64',
        ]);
        $message = $data['merchantCode'].$data['amount'].$data['merchantOrderId'].$data['reference'].$data['paymentCode'].$data['resultCode'].($data['publisherOrderId'] ?? '');
        abort_unless($data['merchantCode'] === config('services.duitku.merchant') && hash_equals(hash_hmac('sha256', $message, $key), $data['signature']), 403);
        $order = Order::where('duitku_reference', $data['reference'])->firstOrFail();
        abort_unless($order->reference() === $data['merchantOrderId'] && (string) $order->amount === (string) $data['amount'], 422);

        if ($data['resultCode'] === '00') {
            $order->settle(null);
        }

        return response('OK');
    }
}
