<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminProductImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_and_remove_photos_on_edit(): void
    {
        $admin = $this->admin();
        $product = Product::query()->create([
            'handle' => 'tenis-teste',
            'title' => 'Tênis Teste',
            'price' => 199.9,
            'available' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.images.store', $product), [
                'images' => [
                    UploadedFile::fake()->image('um.jpg', 40, 40),
                    UploadedFile::fake()->image('dois.jpg', 40, 40),
                ],
            ])
            ->assertRedirect(route('admin.products.show', $product));

        $this->assertSame(2, $product->images()->count());

        $first = $product->images()->first();

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.products.images.destroy', [$product, $first]))
            ->assertRedirect(route('admin.products.show', $product));

        $this->assertSame(1, $product->fresh()->images()->count());
        $this->assertFalse($product->images()->whereKey($first->id)->exists());
    }

    private function admin(): User
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin-images@vsimports.test',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(public_path('images/products'));
        parent::tearDown();
    }
}
