<?php

namespace App\Services;

use App\Exceptions\PagBankException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PagBankClient
{
    public function configured(): bool
    {
        return $this->token() !== '';
    }

    public function hasPublicKey(): bool
    {
        return (string) config('pagbank.public_key') !== '';
    }

    public function publicKey(): string
    {
        return (string) config('pagbank.public_key');
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createOrder(array $payload, ?string $idempotencyKey = null): array
    {
        $request = $this->http();

        if ($idempotencyKey) {
            $request = $request->withHeaders(['x-idempotency-key' => $idempotencyKey]);
        }

        $response = $request->post('orders', $payload);

        if (! $response->successful()) {
            Log::warning('PagBank create order failed', [
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new PagBankException($this->errorMessage($response, 'Não foi possível criar o pagamento no PagBank.'));
        }

        return $response->json() ?? [];
    }

    /**
     * @return array<string, mixed>
     */
    public function getOrder(string $orderId): array
    {
        $response = $this->http()->get('orders/'.$orderId);

        if (! $response->successful()) {
            Log::warning('PagBank get order failed', [
                'order' => $orderId,
                'status' => $response->status(),
            ]);

            throw new PagBankException($this->errorMessage($response, 'Não foi possível consultar o pagamento no PagBank.'));
        }

        return $response->json() ?? [];
    }

    private function http(): \Illuminate\Http\Client\PendingRequest
    {
        if (! $this->configured()) {
            throw new PagBankException('PagBank ainda não está configurado. Informe PAGBANK_TOKEN no .env.');
        }

        return Http::baseUrl($this->baseUrl())
            ->timeout((int) config('pagbank.timeout', 25))
            ->acceptJson()
            ->asJson()
            ->withToken($this->token());
    }

    private function token(): string
    {
        return trim((string) config('pagbank.token'));
    }

    private function baseUrl(): string
    {
        return config('pagbank.sandbox')
            ? 'https://sandbox.api.pagseguro.com'
            : 'https://api.pagseguro.com';
    }

    private function errorMessage(Response $response, string $fallback): string
    {
        $messages = $response->json('error_messages');

        if (is_array($messages) && isset($messages[0]['description']) && is_string($messages[0]['description'])) {
            return $messages[0]['description'];
        }

        $message = $response->json('message') ?? $response->json('error_messages.0.message');

        return is_string($message) && $message !== '' ? $message : $fallback;
    }
}
