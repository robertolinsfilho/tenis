<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductMassPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_change_price_of_selected_products(): void
    {
        $admin = $this->admin();
        $first = $this->product('one', 199);
        $second = $this->product('two', 299);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.mass'), [
                'selected' => [$first->id, $second->id],
                'mass_action' => 'change_price',
                'price' => '399,90',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals(399.90, $first->fresh()->price);
        $this->assertEquals(399.90, $second->fresh()->price);
        $this->assertEquals(399.90, $first->variants()->first()->price);
        $this->assertEquals(399.90, $second->variants()->first()->price);
    }

    public function test_admin_can_change_price_of_all_search_results(): void
    {
        $admin = $this->admin();
        $match = $this->product('nike-dunk', 250);
        $other = $this->product('adidas-samba', 180);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.mass'), [
                'mass_action' => 'change_price',
                'price' => '320',
                'apply_to_search' => '1',
                'q' => 'nike',
            ])
            ->assertRedirect();

        $this->assertEquals(320.0, $match->fresh()->price);
        $this->assertEquals(180.0, $other->fresh()->price);
    }

    private function admin(): User
    {
        $admin = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin-mass@vsimports.test',
            'password' => 'password',
        ]);

        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function product(string $handle, float $price): Product
    {
        $product = Product::query()->create([
            'handle' => $handle,
            'title' => $handle,
            'price' => $price,
            'available' => true,
        ]);

        $product->variants()->create([
            'title' => '40',
            'price' => $price,
            'available' => true,
            'option1' => '40',
        ]);

        return $product;
    }
}
