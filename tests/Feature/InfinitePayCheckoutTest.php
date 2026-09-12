<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InfinitePayCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_link_and_redirects_to_infinitepay(): void
    {
        Http::fake([
            'https://api.checkout.infinitepay.io/links' => Http::response([
                'url' => 'https://checkout.infinitepay.io/vsimports-test/abc123',
                'slug' => 'abc123',
            ], 200),
        ]);

        $variant = $this->variant();

        $response = $this->withSession(['cart' => [$variant->id => 1]])
            ->post('/checkout', $this->checkoutPayload());

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $response->assertRedirect('https://checkout.infinitepay.io/vsimports-test/abc123');

        $this->assertSame('pending', $order->status);
        $this->assertFalse($order->isPaid());
        $this->assertSame('abc123', $order->infinitepay_slug);
        $this->assertSame(95.0, (float) $order->total);
        $this->assertSame(0, $order->invoices()->count());

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.checkout.infinitepay.io/links'
                && $request['handle'] === 'vsimports-test'
                && $request['items'][0]['price'] === 9500
                && $request['order_nsu'] !== null;
        });
    }

    public function test_test_mode_stays_on_site_and_can_simulate_payment(): void
    {
        config(['infinitepay.test' => true]);
        Http::fake();

        $variant = $this->variant();

        $response = $this->withSession(['cart' => [$variant->id => 1]])
            ->post('/checkout', $this->checkoutPayload());

        $order = Order::query()->firstOrFail();
        $response->assertRedirect(route('checkout.pay', $order->number));
        Http::assertNothingSent();

        $this->post(route('checkout.pay.simulate', $order->number))
            ->assertRedirect(route('order.show', $order->number));

        $order->refresh();
        $this->assertTrue($order->isPaid());
        $this->assertSame(1, $order->invoices()->count());
    }

    public function test_webhook_marks_order_paid_after_payment_check(): void
    {
        Http::fake([
            'https://api.checkout.infinitepay.io/links' => Http::response([
                'url' => 'https://checkout.infinitepay.io/vsimports-test/abc123',
                'slug' => 'abc123',
            ], 200),
            'https://api.checkout.infinitepay.io/payment_check' => Http::response([
                'success' => true,
                'paid' => true,
                'amount' => 9500,
                'paid_amount' => 9500,
                'installments' => 1,
                'capture_method' => 'pix',
            ], 200),
        ]);

        $variant = $this->variant();

        $this->withSession(['cart' => [$variant->id => 1]])
            ->post('/checkout', $this->checkoutPayload());

        $order = Order::query()->firstOrFail();

        $this->postJson('/webhooks/infinitepay', [
            'invoice_slug' => 'abc123',
            'amount' => 9500,
            'paid_amount' => 9500,
            'installments' => 1,
            'capture_method' => 'pix',
            'transaction_nsu' => 'txn-1',
            'order_nsu' => $order->number,
            'receipt_url' => 'https://comprovante.test/1',
        ])->assertOk()->assertJson(['success' => true]);

        $order->refresh();

        $this->assertTrue($order->isPaid());
        $this->assertSame('pix', $order->payment_method);
        $this->assertSame('txn-1', $order->infinitepay_transaction_nsu);
        $this->assertSame(1, $order->invoices()->count());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function checkoutPayload(array $overrides = []): array
    {
        return [
            'customer_name' => 'Maria Souza',
            'email' => 'maria@vsimports.test',
            'phone' => '11988887777',
            'tax_id' => '11144477735',
            'zip' => '01310100',
            'address' => 'Av. Paulista',
            'number_address' => '1000',
            'neighborhood' => 'Bela Vista',
            'city' => 'São Paulo',
            'state' => 'SP',
            'payment_method' => 'pix',
            ...$overrides,
        ];
    }

    private function variant(float $price = 100): \App\Models\ProductVariant
    {
        $product = Product::query()->create([
            'handle' => 'air-max-test-'.uniqid(),
            'title' => 'Air Max Test',
            'price' => $price,
            'available' => true,
        ]);

        return $product->variants()->create([
            'title' => '40',
            'price' => $price,
            'available' => true,
            'option1' => '40',
        ]);
    }
}
