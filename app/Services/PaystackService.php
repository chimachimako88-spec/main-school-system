<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Thin wrapper around the Paystack REST API.
 * Amounts are always in the smallest currency unit (kobo for NGN).
 */
class PaystackService
{
    public function currency(): string
    {
        return strtoupper((string) config('services.paystack.currency', 'NGN'));
    }

    /**
     * Start a transaction. Returns Paystack's data array
     * (authorization_url, access_code, reference).
     *
     * @param  array<string, mixed>  $metadata
     * @return array<string, mixed>
     */
    public function initialize(
        string $email,
        int $amountKobo,
        string $reference,
        string $callbackUrl,
        array $metadata = []
    ): array {
        try {
            $response = $this->client()->post('/transaction/initialize', [
                'email' => $email,
                'amount' => $amountKobo,
                'reference' => $reference,
                'currency' => $this->currency(),
                'callback_url' => $callbackUrl,
                'metadata' => $metadata,
            ]);
        } catch (ConnectionException $e) {
            Log::error('Paystack initialize: connection failed', ['error' => $e->getMessage()]);

            throw new RuntimeException('Could not reach Paystack. Please try again.', 0, $e);
        }

        $body = $response->json() ?? [];

        if (! $response->successful() || ! ($body['status'] ?? false) || empty($body['data']['authorization_url'])) {
            Log::warning('Paystack initialize failed', ['status' => $response->status(), 'body' => $body]);

            throw new RuntimeException($body['message'] ?? 'Paystack could not start this payment.');
        }

        return $body['data'];
    }

    /**
     * Ask Paystack for the real state of a transaction.
     *
     * @return array<string, mixed>
     */
    public function verify(string $reference): array
    {
        try {
            $response = $this->client()
                ->retry(2, 300, throw: false)
                ->get('/transaction/verify/'.rawurlencode($reference));
        } catch (ConnectionException $e) {
            Log::error('Paystack verify: connection failed', ['reference' => $reference, 'error' => $e->getMessage()]);

            throw new RuntimeException('Could not reach Paystack to confirm the payment.', 0, $e);
        }

        $body = $response->json() ?? [];

        if (! $response->successful() || ! ($body['status'] ?? false) || ! isset($body['data'])) {
            Log::warning('Paystack verify failed', ['reference' => $reference, 'status' => $response->status(), 'body' => $body]);

            throw new RuntimeException($body['message'] ?? 'Paystack could not confirm this payment.');
        }

        return $body['data'];
    }

    /**
     * Check the x-paystack-signature header of a webhook request.
     */
    public function isValidWebhookSignature(string $rawPayload, ?string $signature): bool
    {
        $secret = (string) config('services.paystack.secret_key');

        if ($secret === '' || $signature === null || $signature === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha512', $rawPayload, $secret), $signature);
    }

    private function client(): PendingRequest
    {
        $secret = (string) config('services.paystack.secret_key');

        if ($secret === '') {
            throw new RuntimeException('Paystack is not configured (PAYSTACK_SECRET_KEY is missing).');
        }

        return Http::withToken($secret)
            ->baseUrl(rtrim((string) config('services.paystack.payment_url', 'https://api.paystack.co'), '/'))
            ->acceptJson()
            ->timeout(20);
    }
}
