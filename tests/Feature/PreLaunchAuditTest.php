<?php

namespace Tests\Feature;

use App\Models\AcademyModule;
use App\Models\Customer;
use App\Models\ForumPost;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Target;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PreLaunchAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_demo_or_quick_login_bypass_routes_exist(): void
    {
        $routes = collect(Route::getRoutes())->map(fn ($r) => $r->uri() . ' ' . ($r->getName() ?? ''));

        foreach (['demo', 'quick-login', 'auto-login'] as $forbidden) {
            $match = $routes->first(fn (string $entry) => str_contains(strtolower($entry), $forbidden));
            $this->assertNull($match, "Found forbidden bypass route matching [{$forbidden}]: {$match}");
        }
    }

    public function test_all_protected_routes_require_authentication(): void
    {
        $protectedGets = [
            '/dashboard',
            '/calculators/hpp',
            '/calculators/pricing',
            '/calculators/bep',
            '/calculators/budgeting',
            '/calculators/promo',
            '/calculators/profit-sharing',
            '/ai/business-idea',
            '/ai/copywriting',
            '/ai/financial-roaster',
            '/ai/swot-analyzer',
            '/ai/brand-maker',
            '/operations/cashflow',
            '/operations/inventory',
            '/operations/invoices',
            '/operations/targets',
            '/operations/customers',
            '/reports/export',
            '/academy',
            '/forum',
            '/profile',
            '/admin/panel',
        ];

        foreach ($protectedGets as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }

        $this->post('/onboarding/complete')->assertRedirect('/login');
        $this->post('/ai/copilot/chat', ['message' => 'halo'])->assertRedirect('/login');
    }

    public function test_new_user_registration_starts_with_clean_zero_data_and_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rina Founder',
            'business_name' => 'Rina Matcha',
            'business_category' => 'F&B',
            'email' => 'rina@brandbaru.id',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'role' => 'admin', // Attempted privilege escalation must be ignored
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::where('email', 'rina@brandbaru.id')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertSame(0, $user->transactions()->count());
        $this->assertSame(0, $user->products()->count());

        $dashboard = $this->actingAs($user)->get('/dashboard');
        $dashboard->assertOk();
        $dashboard->assertSee('Rp 0');
        $dashboard->assertSee('Mulai Bisnis dalam 3 Langkah');
    }

    public function test_standard_user_receives_403_on_all_admin_endpoints(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);

        $module = AcademyModule::create([
            'admin_id' => $admin->id,
            'title' => 'Modul Test Admin',
            'slug' => 'modul-test-admin',
            'category' => 'Finance',
            'content' => 'Isi modul',
            'read_time_minutes' => 3,
        ]);

        $post = ForumPost::create([
            'user_id' => $otherUser->id,
            'title' => 'Diskusi Uji',
            'body' => 'Body',
            'tag' => 'General',
            'upvotes' => 0,
        ]);

        $this->actingAs($user)->get('/admin/panel')->assertForbidden();
        $this->actingAs($user)->patch("/admin/users/{$otherUser->id}/role", ['role' => 'admin'])->assertForbidden();
        $this->actingAs($user)->delete("/admin/users/{$otherUser->id}")->assertForbidden();
        $this->actingAs($user)->delete("/admin/forum/{$post->id}")->assertForbidden();
        $this->actingAs($user)->post('/academy', [
            'title' => 'Illegal',
            'category' => 'Test',
            'read_time_minutes' => 2,
            'content' => 'Blocked',
        ])->assertForbidden();
        $this->actingAs($user)->put("/academy/{$module->id}", [
            'title' => 'Changed',
            'category' => 'Test',
            'read_time_minutes' => 2,
            'content' => 'Blocked',
        ])->assertForbidden();
        $this->actingAs($user)->delete("/academy/{$module->id}")->assertForbidden();
    }

    public function test_all_four_main_categories_plus_academy_forum_and_admin_are_accessible(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        foreach ([
            '/dashboard',
            '/calculators/hpp',
            '/ai/business-idea',
            '/operations/cashflow',
            '/academy',
            '/forum',
        ] as $uri) {
            $this->actingAs($user)->get($uri)->assertOk();
        }

        $this->actingAs($admin)->get('/admin/panel')->assertOk();
    }

    public function test_cross_user_data_isolation_prevents_accessing_or_modifying_other_users_records(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $intruder = User::factory()->create(['role' => 'user']);

        $tx = Transaction::create([
            'user_id' => $owner->id,
            'type' => 'income',
            'category' => 'Penjualan',
            'amount' => 777000,
            'transaction_date' => now()->toDateString(),
            'description' => 'RAHASIA OWNER TX',
        ]);

        $product = Product::create([
            'user_id' => $owner->id,
            'name' => 'RAHASIA PRODUK OWNER',
            'sku' => 'OWN-001',
            'stock' => 20,
            'min_stock_alert' => 5,
            'hpp_price' => 15000,
            'selling_price' => 35000,
            'marketplace_platform' => 'direct',
            'marketplace_fee_percent' => 0,
        ]);

        $customer = Customer::create([
            'user_id' => $owner->id,
            'name' => 'RAHASIA PELANGGAN OWNER',
            'whatsapp' => '628111111111',
            'total_orders' => 1,
            'total_spent' => 50000,
        ]);

        $invoice = Invoice::create([
            'user_id' => $owner->id,
            'customer_id' => $customer->id,
            'invoice_number' => 'INV-SECRET-001',
            'items_json' => [['name' => 'Item', 'qty' => 1, 'price' => 50000, 'total' => 50000]],
            'subtotal' => 50000,
            'discount' => 0,
            'total_amount' => 50000,
            'status' => 'unpaid',
        ]);

        $target = Target::create([
            'user_id' => $owner->id,
            'title' => 'RAHASIA TARGET OWNER',
            'target_amount' => 10000000,
            'current_amount' => 1000000,
            'deadline' => now()->addDays(30)->toDateString(),
        ]);

        // Index pages of intruder must not display owner's records
        $this->actingAs($intruder)->get('/operations/cashflow')->assertDontSee('RAHASIA OWNER TX');
        $this->actingAs($intruder)->get('/operations/inventory')->assertDontSee('RAHASIA PRODUK OWNER');
        $this->actingAs($intruder)->get('/operations/customers')->assertDontSee('RAHASIA PELANGGAN OWNER');
        $this->actingAs($intruder)->get('/operations/invoices')->assertDontSee('INV-SECRET-001');
        $this->actingAs($intruder)->get('/operations/targets')->assertDontSee('RAHASIA TARGET OWNER');

        // Direct ID manipulation must fail with 403
        $this->actingAs($intruder)->put("/operations/cashflow/{$tx->id}", [
            'type' => 'expense',
            'category' => 'Operasional',
            'amount' => 1000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Hacked',
        ])->assertForbidden();
        $this->actingAs($intruder)->delete("/operations/cashflow/{$tx->id}")->assertForbidden();

        $this->actingAs($intruder)->put("/operations/inventory/{$product->id}", [
            'name' => 'Hacked',
            'sku' => 'HCK',
            'stock' => 0,
            'min_stock_alert' => 0,
            'hpp_price' => 1,
            'selling_price' => 1,
            'marketplace_platform' => 'direct',
            'marketplace_fee_percent' => 0,
        ])->assertForbidden();
        $this->actingAs($intruder)->patch("/operations/inventory/{$product->id}/adjust", ['delta' => -5])->assertForbidden();
        $this->actingAs($intruder)->delete("/operations/inventory/{$product->id}")->assertForbidden();

        $this->actingAs($intruder)->patch("/operations/invoices/{$invoice->id}/status", ['status' => 'paid'])->assertForbidden();
        $this->actingAs($intruder)->get("/operations/invoices/{$invoice->id}/pdf")->assertForbidden();
        $this->actingAs($intruder)->delete("/operations/invoices/{$invoice->id}")->assertForbidden();

        $this->actingAs($intruder)->put("/operations/targets/{$target->id}", [
            'title' => 'Hacked',
            'target_amount' => 1000,
            'current_amount' => 0,
            'deadline' => now()->toDateString(),
        ])->assertForbidden();
        $this->actingAs($intruder)->delete("/operations/targets/{$target->id}")->assertForbidden();

        $this->actingAs($intruder)->put("/operations/customers/{$customer->id}", [
            'name' => 'Hacked',
            'whatsapp' => '6289999',
        ])->assertForbidden();
        $this->actingAs($intruder)->delete("/operations/customers/{$customer->id}")->assertForbidden();

        // Calculator endpoints scoped to user products must reject foreign product_id
        $this->actingAs($intruder)->post('/calculators/pricing/apply', [
            'product_id' => $product->id,
            'selling_price' => 999999,
            'marketplace_platform' => 'direct',
            'marketplace_fee_percent' => 0,
        ])->assertSessionHasErrors('product_id');

        $this->assertSame(35000.0, (float) $product->fresh()->selling_price);
        $this->assertDatabaseHas('transactions', ['id' => $tx->id, 'description' => 'RAHASIA OWNER TX']);
    }

    public function test_production_error_pages_do_not_expose_stack_traces(): void
    {
        config(['app.debug' => false, 'app.env' => 'production']);

        $res404 = $this->get('/halaman-tidak-ditemukan-xyz');
        $res404->assertStatus(404);
        $res404->assertSee('Halaman Tidak Ditemukan');
        $res404->assertDontSee('Stack trace');
        $res404->assertDontSee('vendor/laravel');

        $rendered500 = view('errors.500')->render();
        $this->assertStringContainsString('Terjadi Kesalahan Sistem', $rendered500);
        $this->assertStringNotContainsString('Stack trace', $rendered500);
    }

    public function test_database_seeder_contains_only_two_owner_accounts_and_five_academy_modules(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, User::count());
        $this->assertDatabaseHas('users', ['email' => 'dev@mspace.id', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'maulana@mspace.id', 'role' => 'user']);
        $this->assertSame(5, AcademyModule::count());
        $this->assertSame(0, Transaction::count());
        $this->assertSame(0, Product::count());
        $this->assertSame(0, Customer::count());
        $this->assertSame(0, Invoice::count());
        $this->assertSame(0, Target::count());
        $this->assertSame(0, ForumPost::count());
    }
}
