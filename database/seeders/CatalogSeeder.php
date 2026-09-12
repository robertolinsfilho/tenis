<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::query()->exists()) {
            return;
        }

        $path = database_path('data/catalog.json');
        $catalog = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $now = now();
        $titles = $this->collectionTitles($catalog);

        $productRows = [];
        foreach ($catalog['products'] as $item) {
            $productRows[] = [
                'handle' => $item['handle'],
                'title' => $item['title'],
                'vendor' => $this->vendorFor($item),
                'type' => $item['type'] ?: null,
                'tags' => json_encode($item['tags'] ?? []),
                'price' => $item['price'] ?? 0,
                'compare_at' => $item['compareAt'] ?? null,
                'available' => (bool) ($item['available'] ?? true),
                'description' => $this->descriptionFor($item),
                'created_at' => $item['createdAt'] ?? $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($productRows, 200) as $chunk) {
            DB::table('products')->insert($chunk);
        }

        $ids = Product::query()->pluck('id', 'handle');

        $imageRows = [];
        $variantRows = [];

        foreach ($catalog['products'] as $item) {
            $productId = $ids[$item['handle']] ?? null;
            if (! $productId) {
                continue;
            }

            foreach (array_values($item['images'] ?? []) as $index => $url) {
                $imageRows[] = [
                    'product_id' => $productId,
                    'url' => $url,
                    'position' => $index,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach ($item['variants'] ?? [] as $variant) {
                $variantRows[] = [
                    'product_id' => $productId,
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
        }

        foreach (array_chunk($imageRows, 300) as $chunk) {
            DB::table('product_images')->insert($chunk);
        }
        foreach (array_chunk($variantRows, 300) as $chunk) {
            DB::table('product_variants')->insert($chunk);
        }

        $homeHandles = collect(config('store.home'))->pluck('title', 'handle');
        $position = 0;
        $pivot = [];
        $seenPivot = [];

        foreach ($catalog['collections'] ?? [] as $handle => $productHandles) {
            $collectionId = DB::table('collections')->insertGetId([
                'handle' => $handle,
                'title' => $titles[$handle] ?? Str::headline(str_replace('-', ' ', $handle)),
                'subtitle' => collect(config('store.home'))->firstWhere('handle', $handle)['subtitle'] ?? null,
                'is_home' => $homeHandles->has($handle) ? 1 : 0,
                'position' => $position++,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach (array_values($productHandles) as $index => $productHandle) {
                if (! isset($ids[$productHandle])) {
                    continue;
                }
                $key = $collectionId.'-'.$ids[$productHandle];
                if (isset($seenPivot[$key])) {
                    continue;
                }
                $seenPivot[$key] = true;
                $pivot[] = [
                    'collection_id' => $collectionId,
                    'product_id' => $ids[$productHandle],
                    'position' => $index,
                ];
            }
        }

        foreach (array_chunk($pivot, 400) as $chunk) {
            DB::table('collection_product')->insert($chunk);
        }
    }

    private function vendorFor(array $item): string
    {
        $known = [
            'Nike', 'Jordan', 'Adidas', 'Yeezy', 'New Balance', 'Asics', 'ASICS',
            'Onitsuka', 'Off-White', 'Off White', 'Puma', 'Birkenstock', 'Salomon',
            'Balenciaga', 'Louis Vuitton', 'Alexander Mcqueen', 'Stussy', 'On Running',
            'Golden Goose', 'Travis Scott', 'The North Face', 'Corteiz', 'Nocta',
        ];

        $haystack = $item['title'].' '.implode(' ', $item['tags'] ?? []);

        foreach ($known as $brand) {
            if (stripos($haystack, $brand) !== false) {
                return $brand === 'ASICS' ? 'Asics' : $brand;
            }
        }

        return $item['tags'][0] ?? 'VS IMPORTS';
    }

    private function descriptionFor(array $item): string
    {
        $brand = $this->vendorFor($item);

        return "O {$item['title']} chega na VS IMPORTS com o visual que está bombando nas ruas. "
            ."Peça da linha {$brand}, pronta para o dia a dia e para montar um look street completo. "
            .'Pagamento com 5% OFF no Pix ou em até 12x no cartão, com frete grátis para todo o Brasil.';
    }

    private function collectionTitles(array $catalog): array
    {
        $titles = [];

        $walk = function (array $items) use (&$titles, &$walk) {
            foreach ($items as $item) {
                if (! empty($item['handle'])) {
                    $titles[$item['handle']] = $item['title'];
                }
                if (! empty($item['children'])) {
                    $walk($item['children']);
                }
            }
        };

        $walk($catalog['nav'] ?? config('store.nav'));
        foreach ($catalog['home'] ?? [] as $item) {
            $titles[$item['handle']] = $item['title'];
        }
        foreach ($catalog['brands'] ?? [] as $item) {
            $titles[$item['handle']] = $item['title'];
        }

        return $titles;
    }
}
