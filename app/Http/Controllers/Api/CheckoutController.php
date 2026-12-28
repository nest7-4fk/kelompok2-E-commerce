<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'gross_amount' => ['required', 'integer', 'min:1000'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
        ]);

        $orderCode = 'BC-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));

        $result = DB::transaction(function () use ($request, $data, $orderCode) {
            $amount = (int) $data['gross_amount'];

            $orderId = DB::table('orders')->insertGetId([
                'order_code' => $orderCode,
                'user_id' => optional($request->user())->id,
                'gross_amount' => $amount,
                'total_amount' => $amount,
                'customer_phone' => $data['customer_phone'] ?? '-',
                'shipping_address' => $data['shipping_address'] ?? '-',
                'status' => 'pending',
                'customer_name' => $data['customer_name'] ?? 'Customer',
                'customer_email' => $data['customer_email'] ?? 'customer@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $baseUrl = config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
                ->acceptJson()
                ->post($baseUrl, [
                    'transaction_details' => [
                        'order_id' => $orderCode,
                        'gross_amount' => $amount,
                    ],
                    'customer_details' => [
                        'first_name' => $data['customer_name'] ?? 'Customer',
                        'email' => $data['customer_email'] ?? 'customer@example.com',
                    ],
                ]);

            if ($response->failed()) {
                throw new \RuntimeException('Midtrans Snap error: ' . $response->body());
            }

            $snap = $response->json();

            DB::table('payments')->insert([
                'order_id' => $orderId,
                'gateway' => 'midtrans',
                'snap_token' => $snap['token'] ?? null,
                'redirect_url' => $snap['redirect_url'] ?? null,
                'transaction_status' => 'pending',
                'payload_raw' => json_encode($snap),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'order_code' => $orderCode,
                'snap_token' => $snap['token'] ?? null,
                'redirect_url' => $snap['redirect_url'] ?? null,
            ];
        });

        return response()->json($result, 201);
    }

    public function webhook(Request $request)
    {
        $payload = $request->all();

        $orderCode = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $serverKey = config('services.midtrans.server_key');

        if (! $orderCode || ! $signatureKey || ! $serverKey) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $expectedSignature = hash('sha512', $orderCode . $statusCode . $grossAmount . $serverKey);
        if (! hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $txStatus = $payload['transaction_status'] ?? 'pending';
        $fraudStatus = $payload['fraud_status'] ?? null;

        $orderStatus = match (true) {
            $txStatus === 'capture' && $fraudStatus === 'challenge' => 'pending',
            in_array($txStatus, ['capture', 'settlement'], true) => 'paid',
            $txStatus === 'pending' => 'pending',
            $txStatus === 'expire' => 'expired',
            in_array($txStatus, ['deny', 'cancel'], true) => 'failed',
            default => 'pending',
        };

        DB::transaction(function () use ($orderCode, $txStatus, $orderStatus, $payload) {
            $order = DB::table('orders')->where('order_code', $orderCode)->lockForUpdate()->first();
            if (! $order) {
                return;
            }

            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'status' => $orderStatus,
                    'updated_at' => now(),
                ]);

            DB::table('payments')
                ->where('order_id', $order->id)
                ->update([
                    'payment_type' => $payload['payment_type'] ?? null,
                    'transaction_status' => $txStatus,
                    'payload_raw' => json_encode($payload),
                    'paid_at' => $orderStatus === 'paid' ? now() : null,
                    'updated_at' => now(),
                ]);
        });

        return response()->json(['message' => 'OK']);
    }
}
