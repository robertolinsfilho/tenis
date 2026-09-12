<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\Product;
use App\Services\BrasileiraoImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrasileiraoImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_imports_jerseys_and_skips_mystery_boxes(): void
    {
        $path = storage_path('framework/brasileirao-fixture.json');
        file_put_contents($path, json_encode([
            'products' => [
                [
                    'handle' => 'camisa-flamengo-home-teste',
                    'title' => 'Camisa Flamengo Home 23/24',
                    'vendor' => 'Flamengo',
                    'type' => 'Camisa de futebol',
                    'tags' => ['brasileirao', 'Flamengo', 'camisa'],
                    'images' => ['https://example.test/flamengo.png'],
                    'variants' => [
                        ['id' => '1', 'title' => 'M', 'price' => 159.9, 'compareAt' => null, 'available' => true, 'option1' => 'M', 'option2' => null],
                    ],
                    'price' => 159.9,
                    'compareAt' => null,
                    'available' => true,
                ],
                [
                    'handle' => 'short-atletico-mineiro-preto',
                    'title' => 'Short Atlético Mineiro Preto',
                    'vendor' => 'Atlético Mineiro',
                    'type' => 'Short de futebol',
                    'tags' => ['brasileirao', 'Atlético Mineiro', 'short'],
                    'images' => ['https://example.test/short.png'],
                    'variants' => [
                        ['id' => '2', 'title' => 'G', 'price' => 89.9, 'compareAt' => null, 'available' => true, 'option1' => 'G', 'option2' => null],
                    ],
                    'price' => 89.9,
                    'compareAt' => null,
                    'available' => true,
                ],
            ],
        ], JSON_THROW_ON_ERROR));

        $result = app(BrasileiraoImporter::class)->import($path);

        $this->assertSame(2, $result['created']);
        $this->assertSame(2, $result['collection']);
        $this->assertSame(2, Product::query()->count());
        $this->assertTrue(Product::query()->where('handle', 'camisa-flamengo-home-teste')->exists());
        $this->assertSame('Flamengo', Product::query()->where('handle', 'camisa-flamengo-home-teste')->value('vendor'));

        $collection = Collection::query()->where('handle', 'brasileirao')->first();
        $this->assertNotNull($collection);
        $this->assertSame(2, $collection->products()->count());
        $this->assertStringContainsString('VS IMPORTS', Product::query()->first()->description);
        $this->assertStringNotContainsString('Caiçara', Product::query()->first()->description);
    }
}
