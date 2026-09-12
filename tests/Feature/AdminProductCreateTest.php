<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminProductCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_product(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin-create@vsimports.test',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $collection = Collection::query()->create([
            'handle' => 'nike',
            'title' => 'Nike',
            'position' => 1,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Adicionar produto');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'title' => 'Nike Dunk Low Teste',
                'handle' => '',
                'price' => '399,90',
                'vendor' => 'Nike',
                'type' => 'Tênis',
                'available' => '1',
                'sizes' => '40, 41, 42',
                'image_urls' => "https://example.test/dunk.jpg\nnao-e-url",
                'collections' => [$collection->id],
            ])
            ->assertRedirect();

        $product = Product::query()->where('handle', 'nike-dunk-low-teste')->first();
        $this->assertNotNull($product);
        $this->assertEquals(399.90, (float) $product->price);
        $this->assertSame(3, $product->variants()->count());
        $this->assertSame(1, $product->images()->count());
        $this->assertTrue($product->collections()->whereKey($collection->id)->exists());
    }

    public function test_admin_can_create_a_product_with_multiple_uploaded_photos(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin-photos@vsimports.test',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'title' => 'Camisa Flamengo Teste',
                'handle' => '',
                'price' => '299,90',
                'available' => '1',
                'sizes' => 'M, G',
                'images' => [
                    UploadedFile::fake()->image('frente.jpg', 40, 40),
                    UploadedFile::fake()->image('costas.jpg', 40, 40),
                ],
            ])
            ->assertRedirect();

        $product = Product::query()->where('handle', 'camisa-flamengo-teste')->first();
        $this->assertNotNull($product);
        $this->assertSame(2, $product->images()->count());
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(public_path('images/products'));
        parent::tearDown();
    }
}
