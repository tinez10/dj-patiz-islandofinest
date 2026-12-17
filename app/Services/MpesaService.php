<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MpesaService
{
    public function isConfigured(): bool
    {
        return filled(config('services.mpesa.consumer_key'))
            && filled(config('services.mpesa.consumer_secret'))
            && filled(config('services.mpesa.shortcode'))
            && filled(config('services.mpesa.passkey'));
    }

    /**
     * @return array{ok: bool, message: string, checkout_request_id?: string, merchant_request_id?: string, response?: array<string, mixed>}
     */
    public function stkPush(Order $order): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok' => false,
                'message' => 'M-Pesa is not configured yet. Add your Daraja credentials to enable live payments.',
            ];
        }

        $timestamp = now()->format('YmdHis');
        $shortcode = (string) config('services.mpesa.shortcode');
        $passkey = (string) config('services.mpesa.passkey');
        $password = base64_encode($shortcode.$passkey.$timestamp);
        $callback = (string) (config('services.mpesa.callback_url') ?: route('mpesa.callback'));
        $phone = $this->normalizePhone($order->mpesa_phone);

        $response = $this->client()->post($this->baseUrl().'/mpesa/stkpush/v1/processrequest', [
            'BusinessShortCode' => $shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            'Amount' => (int) round((float) $order->total),
            'PartyA' => $phone,
            'PartyB' => $shortcode,
            'PhoneNumber' => $phone,
            'CallBackURL' => $callback,
            'AccountReference' => $order->order_number,
            'TransactionDesc' => 'DJ Patiz merch '.$order->order_number,
        ]);

        /** @var array<string, mixed> $data */
        $data = $response->json() ?? [];

        if ($response->successful() && (string) ($data['ResponseCode'] ?? '') === '0') {
            return [
                'ok' => true,
                'message' => (string) ($data['CustomerMessage'] ?? 'Check your phone and enter your M-Pesa PIN to complete payment.'),
                'checkout_request_id' => (string) ($data['CheckoutRequestID'] ?? ''),
                'merchant_request_id' => (string) ($data['MerchantRequestID'] ?? ''),
                'response' => $data,
            ];
        }

        $message = (string) ($data['errorMessage'] ?? $data['ResponseDescription'] ?? $data['CustomerMessage'] ?? 'M-Pesa could not start the payment. Please check the number and try again.');

        return [
            'ok' => false,
            'message' => $message,
            'response' => $data,
        ];
    }

    /**
     * @return array{ok: bool, paid: bool, receipt?: string, message: string}
     */
    public function query(Order $order): array
    {
        if (! $this->isConfigured() || ! $order->mpesa_checkout_request_id) {
            return [
                'ok' => false,
                'paid' => $order->isPaid(),
                'message' => 'Payment status is not available yet.',
            ];
        }

        $timestamp = now()->format('YmdHis');
        $shortcode = (string) config('services.mpesa.shortcode');
        $passkey = (string) config('services.mpesa.passkey');
        $password = base64_encode($shortcode.$passkey.$timestamp);

        $response = $this->client()->post($this->baseUrl().'/mpesa/stkpushquery/v1/query', [
            'BusinessShortCode' => $shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'CheckoutRequestID' => $order->mpesa_checkout_request_id,
        ]);

        /** @var array<string, mixed> $data */
        $data = $response->json() ?? [];
        $resultCode = (string) ($data['ResultCode'] ?? '');

        if ($resultCode === '0') {
            return [
                'ok' => true,
                'paid' => true,
                'message' => (string) ($data['ResultDesc'] ?? 'Payment confirmed.'),
            ];
        }

        return [
            'ok' => $response->successful(),
            'paid' => false,
            'message' => (string) ($data['ResultDesc'] ?? $data['errorMessage'] ?? 'Payment not confirmed yet.'),
        ];
    }

    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '254'.substr($digits, 1);
        }

        if (str_starts_with($digits, '254')) {
            return $digits;
        }

        if (str_starts_with($digits, '7') || str_starts_with($digits, '1')) {
            return '254'.$digits;
        }

        return $digits;
    }

    private function client(): PendingRequest
    {
        return Http::withToken($this->accessToken())
            ->acceptJson()
            ->asJson()
            ->timeout(30);
    }

    private function accessToken(): string
    {
        $key = (string) config('services.mpesa.consumer_key');
        $secret = (string) config('services.mpesa.consumer_secret');

        $response = Http::withBasicAuth($key, $secret)
            ->acceptJson()
            ->timeout(30)
            ->get($this->baseUrl().'/oauth/v1/generate', [
                'grant_type' => 'client_credentials',
            ]);

        $token = $response->json('access_token');

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Could not get an M-Pesa access token.');
        }

        return $token;
    }

    private function baseUrl(): string
    {
        return config('services.mpesa.env') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }
}
