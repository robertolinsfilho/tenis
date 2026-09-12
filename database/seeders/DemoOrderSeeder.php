<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\IncrementId;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::query()->exists()) {
            return;
        }

        $customer = User::query()->where('email', 'demo@kicks.test')->first();
        $products = Product::query()->with('variants')->where('available', true)->limit(4)->get();

        if ($products->isEmpty()) {
            return;
        }

        $samples = [
            ['status' => 'processing', 'payment' => 'pix', 'name' => 'Maria Souza', 'email' => 'maria@vsimports.test', 'city' => 'São Paulo', 'state' => 'SP'],
            ['status' => 'complete', 'payment' => 'card', 'name' => 'João Lima', 'email' => $customer?->email ?? 'joao@vsimports.test', 'city' => 'Rio de Janeiro', 'state' => 'RJ'],
            ['status' => 'pending', 'payment' => 'card', 'name' => 'Ana Costa', 'email' => 'ana@vsimports.test', 'city' => 'Belo Horizonte', 'state' => 'MG'],
        ];

        foreach ($samples as $i => $sample) {
            $product = $products[$i] ?? $products->first();
            $variant = $product->variants->first();
            $qty = $i + 1;
            $price = (float) ($variant?->price ?: $product->price);
            $subtotal = $price * $qty;
            $discount = $sample['payment'] === 'pix' ? round($subtotal * 0.05, 2) : 0;

            $order = Order::query()->create([
                'user_id' => $sample['email'] === $customer?->email ? $customer?->id : null,
                'number' => 'KCK-'.now()->format('Ymd').'-D'.($i + 1).strtoupper(substr(md5($sample['email']), 0, 3)),
                'status' => $sample['status'],
                'customer_name' => $sample['name'],
                'email' => $sample['email'],
                'phone' => '1199999000'.$i,
                'address' => 'Rua das Compras',
                'number_address' => (string) (100 + $i),
                'neighborhood' => 'Centro',
                'city' => $sample['city'],
                'state' => $sample['state'],
                'zip' => '0100100'.$i,
                'payment_method' => $sample['payment'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $subtotal - $discount,
                'tracking_code' => 'BR'.(100000000 + $i),
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'title' => $product->title,
                'size' => $variant?->sizeLabel() ?: 'M',
                'quantity' => $qty,
                'price' => $price,
            ]);

            if (in_array($sample['status'], ['processing', 'complete'], true)) {
                $invoice = $order->invoices()->create([
                    'number' => IncrementId::next('invoices'),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $subtotal - $discount,
                ]);
                $order->addComment('Invoice #'.$invoice->number.' created.');
            }

            if ($sample['status'] === 'complete') {
                $shipment = $order->shipments()->create([
                    'number' => IncrementId::next('shipments'),
                    'carrier' => 'Correios',
                    'tracking_code' => $order->tracking_code,
                ]);
                $order->addComment('Shipment #'.$shipment->number.' created.');
            }

            $order->addComment('Order placed from storefront.');
        }
    }
}
