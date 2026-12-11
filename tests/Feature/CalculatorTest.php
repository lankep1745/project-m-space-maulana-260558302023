<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_calculators(): void
    {
        $routes = [
            '/calculators/hpp',
            '/calculators/pricing',
            '/calculators/bep',
            '/calculators/budgeting',
            '/calculators/promo',
            '/calculators/profit-sharing',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_authenticated_user_can_access_all_six_calculators(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $routes = [
            '/calculators/hpp',
            '/calculators/pricing',
            '/calculators/bep',
            '/calculators/budgeting',
            '/calculators/promo',
            '/calculators/profit-sharing',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk();
        }
    }

    public function test_user_can_save_hpp_as_new_product_with_components(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post('/calculators/hpp/save', [
            'mode' => 'new',
            'name' => 'Kopi Susu Signature',
            'sku' => 'KS-SIG-01',
            'stock' => 30,
            'min_stock_alert' => 5,
            'selling_price' => 25000,
            'batch_units' => 10,
            'components' => [
                ['component_name' => 'Espresso & Milk', 'category' => 'bahan_baku', 'batch_cost' => 80000],
                ['component_name' => 'Cup & Lid', 'category' => 'kemasan', 'batch_cost' => 20000],
            ],
        ]);

        $response->assertRedirect('/calculators/hpp');

        $product = Product::where('sku', 'KS-SIG-01')->first();
        $this->assertNotNull($product);
        $this->assertEquals(10000.00, (float) $product->hpp_price);
        $this->assertCount(2, $product->hppComponents);
    }

    public function test_user_can_apply_pricing_simulation_to_product(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'Tee Heavyweight',
            'sku' => 'TL-HVY-01',
            'stock' => 15,
            'min_stock_alert' => 5,
            'hpp_price' => 70000,
            'selling_price' => 120000,
            'marketplace_platform' => 'direct',
            'marketplace_fee_percent' => 0,
        ]);

        $response = $this->actingAs($user)->post('/calculators/pricing/apply', [
            'product_id' => $product->id,
            'selling_price' => 159000,
            'marketplace_platform' => 'shopee',
            'marketplace_fee_percent' => 7.5,
        ]);

        $response->assertRedirect('/calculators/pricing');

        $product->refresh();
        $this->assertEquals(159000.00, (float) $product->selling_price);
        $this->assertEquals('shopee', $product->marketplace_platform);
        $this->assertEquals(7.50, (float) $product->marketplace_fee_percent);
    }
}
