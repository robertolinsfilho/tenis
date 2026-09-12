<?php

namespace Tests\Feature;

use App\Mail\NewOrderAdminMail;
use App\Mail\OrderCreatedMail;
use App\Mail\OrderPaidMail;
use App\Mail\OrderShippedMail;
use App\Mail\TestMail;
use App\Models\Order;
use App\Models\Product;
use App\Services\StoreMailer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StoreMailerTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_created_email_is_sent_to_customer(): void
    {
        Mail::fake();

        $order = $this->order();

        app(StoreMailer::class)->orderCreated($order);

        Mail::assertSent(OrderCreatedMail::class, fn (OrderCreatedMail $mail) => $mail->hasTo($order->email));
    }

    public function test_order_paid_emails_go_to_customer_and_store(): void
    {
        Mail::fake();
        config(['store.notify_email' => 'loja@vsimports.test']);

        $order = $this->order();

        app(StoreMailer::class)->orderPaid($order);

        Mail::assertSent(OrderPaidMail::class, fn (OrderPaidMail $mail) => $mail->hasTo($order->email));
        Mail::assertSent(NewOrderAdminMail::class, fn (NewOrderAdminMail $mail) => $mail->hasTo('loja@vsimports.test'));
    }

    public function test_shipped_email_is_sent(): void
    {
        Mail::fake();

        $order = $this->order();
        $shipment = $order->shipments()->create([
            'number' => 'SHP-1',
            'carrier' => 'Correios',
            'tracking_code' => 'BR123',
        ]);

        app(StoreMailer::class)->orderShipped($order, $shipment);

        Mail::assertSent(OrderShippedMail::class, fn (OrderShippedMail $mail) => $mail->hasTo($order->email));
    }

    public function test_test_mail_is_sent(): void
    {
        Mail::fake();

        app(StoreMailer::class)->test('teste@vsimports.test');

        Mail::assertSent(TestMail::class, fn (TestMail $mail) => $mail->hasTo('teste@vsimports.test'));
    }

    private function order(): Order
    {
        $product = Product::query()->create([
            'handle' => 'mail-test-'.uniqid(),
            'title' => 'Nike Dunk Test',
            'price' => 399.90,
            'available' => true,
        ]);

        $order = Order::query()->create([
            'number' => 'KCK-MAIL-'.strtoupper(substr(uniqid(), -4)),
            'status' => 'pending',
            'customer_name' => 'Maria Souza',
            'email' => 'maria@vsimports.test',
            'phone' => '11988887777',
            'address' => 'Av. Paulista',
            'number_address' => '1000',
            'neighborhood' => 'Bela Vista',
            'city' => 'São Paulo',
            'state' => 'SP',
            'zip' => '01310100',
            'payment_method' => 'pix',
            'subtotal' => 399.90,
            'discount' => 19.99,
            'total' => 379.91,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'title' => $product->title,
            'size' => '40',
            'quantity' => 1,
            'price' => 399.90,
        ]);

        return $order->load('items');
    }
}
