<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_all_five_operational_pages(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $routes = [
            '/operations/cashflow',
            '/operations/inventory',
            '/operations/invoices',
            '/operations/targets',
            '/operations/customers',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($user)->get($uri)->assertOk();
        }
    }

    public function test_user_can_store_cashflow_transaction(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post('/operations/cashflow', [
            'type' => 'income',
            'category' => 'Penjualan Produk',
            'amount' => 450000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Order Kopi Susu Event Kampus',
        ]);

        $response->assertRedirect('/operations/cashflow');

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'income',
            'category' => 'Penjualan Produk',
            'amount' => 450000.00,
        ]);
    }

    public function test_user_can_adjust_inventory_stock_quickly(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'Matcha Oat',
            'sku' => 'MS-MO-01',
            'stock' => 4,
            'min_stock_alert' => 5,
            'hpp_price' => 14000,
            'selling_price' => 30000,
            'marketplace_platform' => 'direct',
            'marketplace_fee_percent' => 0,
        ]);

        $this->actingAs($user)->patch("/operations/inventory/{$product->id}/adjust", [
            'delta' => 5,
        ])->assertRedirect('/operations/inventory');

        $this->assertSame(9, $product->fresh()->stock);
    }

    public function test_marking_invoice_paid_syncs_cashflow_and_customer_and_downloads_pdf(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'business_name' => 'Kopi Skena Lab',
        ]);

        $customer = Customer::create([
            'user_id' => $user->id,
            'name' => 'Raka Pratama',
            'whatsapp' => '6281234567890',
            'total_orders' => 1,
            'total_spent' => 100000,
        ]);

        $this->actingAs($user)->post('/operations/invoices', [
            'customer_mode' => 'existing',
            'customer_id' => $customer->id,
            'discount' => 10000,
            'status' => 'unpaid',
            'items' => [
                ['name' => 'Boxy Tee Washed Black', 'qty' => 2, 'price' => 150000],
            ],
        ])->assertRedirect('/operations/invoices');

        $invoice = Invoice::where('user_id', $user->id)->firstOrFail();
        $this->assertEquals(290000.00, (float) $invoice->total_amount);

        // Toggle unpaid -> paid
        $this->actingAs($user)->patch("/operations/invoices/{$invoice->id}/status", [
            'status' => 'paid',
        ])->assertRedirect('/operations/invoices');

        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'income',
            'amount' => 290000.00,
            'description' => 'Pelunasan Invoice ' . $invoice->invoice_number,
        ]);

        $customer->refresh();
        $this->assertSame(2, $customer->total_orders);
        $this->assertEquals(390000.00, (float) $customer->total_spent);

        // Download PDF via DomPDF
        $pdfResponse = $this->actingAs($user)->get("/operations/invoices/{$invoice->id}/pdf");
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }
}
