<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class BrasileiraoImporter
{
    public function import(string $path): array
    {
        $catalog = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $items = $catalog['products'] ?? [];
        $now = now();
        $created = 0;
        $updated = 0;

        $collection = Collection::query()->updateOrCreate(
            ['handle' => 'brasileirao'],
            [
                'title' => 'Brasileirão',
                'subtitle' => 'Camisas dos clubes do Brasil',
                'is_home' => true,
                'position' => 0,
            ]
        );

        $productIds = [];

        foreach ($items as $index => $item) {
            $handle = $item['handle'] ?? null;
            if (! $handle) {
                continue;
            }

            $payload = [
                'title' => $item['title'],
                'vendor' => $item['vendor'] ?? 'VS IMPORTS',
                'type' => $item['type'] ?: 'Camisa de futebol',
                'tags' => $item['tags'] ?? ['brasileirao'],
                'price' => $item['price'] ?? 0,
                'compare_at' => $item['compareAt'] ?? null,
                'available' => (bool) ($item['available'] ?? true),
                'description' => $this->descriptionFor($item),
            ];

            $product = Product::query()->where('handle', $handle)->first();

            if ($product) {
                $product->fill($payload)->save();
                $updated++;
            } else {
                $product = Product::query()->create(['handle' => $handle, ...$payload]);
                $created++;
            }

            if ($product->images()->doesntExist()) {
                $imageRows = [];
                foreach (array_values($item['images'] ?? []) as $position => $url) {
                    $imageRows[] = [
                        'product_id' => $product->id,
                        'url' => $url,
                        'position' => $position,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                if ($imageRows) {
                    DB::table('product_images')->insert($imageRows);
                }
            }

            if ($product->variants()->doesntExist()) {
                $variantRows = [];
                foreach ($item['variants'] ?? [] as $variant) {
                    $variantRows[] = [
                        'product_id' => $product->id,
                        'external_id' => $variant['id'] ?? null,
                        'title' => $variant['title'] ?? 'Único',
                        'price' => $variant['price'] ?? $item['price'] ?? 0,
                        'compare_at' => $variant['compareAt'] ?? $item['compareAt'] ?? null,
                        'available' => (bool) ($variant['available'] ?? true),
                        'option1' => $variant['option1'] ?? null,
                        'option2' => $variant['option2'] ?? null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                if ($variantRows) {
                    DB::table('product_variants')->insert($variantRows);
                }
            }

            $productIds[$product->id] = ['position' => $index];
        }

        $collection->products()->sync($productIds);

        return [
            'created' => $created,
            'updated' => $updated,
            'collection' => count($productIds),
        ];
    }

    private function descriptionFor(array $item): string
    {
        $kind = str_starts_with((string) ($item['type'] ?? ''), 'Short') ? 'O short' : 'A camisa';

        return "{$kind} {$item['title']} chega na VS IMPORTS para quem curte futebol de verdade. "
            ."Peça do {$item['vendor']}, pronta para o dia a dia e para o estádio. "
            .'Pagamento com 5% OFF no Pix ou em até 12x no cartão, com frete grátis para todo o Brasil.';
    }
}
