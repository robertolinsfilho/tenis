<?php

namespace App\Services;

use App\Exceptions\InfinitePayException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InfinitePayClient
{
    public function handle(): string
    {
        $handle = ltrim((string) config('infinitepay.handle'), '$');

        if ($handle === '') {
            throw new InfinitePayException('InfinitePay não configurada. Informe INFINITEPAY_HANDLE no .env.');
        }

        return $handle;
    }

    public function configured(): bool
    {
        return $this->testing() || ltrim((string) config('infinitepay.handle'), '$') !== '';
    }

    public function testing(): bool
    {
        return (bool) config('infinitepay.test');
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{url: string, slug: ?string}
     */
    public function createLink(array $payload): array
    {
        $response = $this->request('links', $payload);

        if (! $response->successful()) {
            Log::warning('InfinitePay link failed', [
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new InfinitePayException($this->errorMessage($response, 'Não foi possível criar o link de pagamento.'));
        }

        $data = $response->json() ?? [];
        $url = $data['checkout_url'] ?? $data['url'] ?? $data['link'] ?? null;

        if (! is_string($url) || $url === '') {
            throw new InfinitePayException('A InfinitePay não devolveu o link de pagamento.');
        }

        return [
            'url' => $url,
            'slug' => $this->string($data['slug'] ?? $data['invoice_slug'] ?? null) ?: $this->slugFromUrl($url),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function paymentCheck(string $orderNsu, string $transactionNsu, string $slug): array
    {
        $response = $this->request('payment_check', [
            'handle' => $this->handle(),
            'order_nsu' => $orderNsu,
            'transaction_nsu' => $transactionNsu,
            'slug' => $slug,
        ]);

        if (! $response->successful()) {
            Log::warning('InfinitePay payment_check failed', [
                'order_nsu' => $orderNsu,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new InfinitePayException($this->errorMessage($response, 'Não foi possível confirmar o pagamento.'));
        }

        return $response->json() ?? [];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function request(string $path, array $payload): Response
    {
        return Http::baseUrl((string) config('infinitepay.base_url'))
            ->timeout((int) config('infinitepay.timeout', 20))
            ->acceptJson()
            ->asJson()
            ->post($path, $payload);
    }

    private function errorMessage(Response $response, string $fallback): string
    {
        $message = $response->json('message') ?? $response->json('error');

        return is_string($message) && $message !== '' ? $message : $fallback;
    }

    private function string(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }

    private function slugFromUrl(string $url): ?string
    {
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $segments = array_values(array_filter(explode('/', $path)));
        $handle = strtolower($this->handle());

        foreach (array_reverse($segments) as $segment) {
            if ($segment === '' || strtolower($segment) === $handle) {
                continue;
            }

            if (strlen($segment) <= 80 && ! str_contains($segment, '.')) {
                return $segment;
            }
        }

        return null;
    }
}
