<?php

namespace Tests\Feature;

use App\Models\AcademyModule;
use App\Models\AiHistory;
use App\Models\ForumPost;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EcosystemAndAiToolsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_all_ai_tools_reports_academy_and_forum(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'business_name' => 'Kopi Test']);

        $module = AcademyModule::create([
            'admin_id' => $admin->id,
            'title' => 'Cara Hitung HPP Kopi',
            'slug' => 'cara-hitung-hpp-kopi',
            'category' => 'Pricing',
            'content' => 'Konten edukasi singkat tentang HPP.',
            'read_time_minutes' => 4,
        ]);

        $post = ForumPost::create([
            'user_id' => $user->id,
            'title' => 'Pitching Kopi Skena',
            'body' => 'Mari diskusi soal margin kopi susu.',
            'tag' => 'Pitching Wall',
            'upvotes' => 2,
        ]);

        $routes = [
            '/ai/business-idea',
            '/ai/copywriting',
            '/ai/financial-roaster',
            '/ai/swot-analyzer',
            '/ai/brand-maker',
            '/reports/export',
            '/academy',
            '/academy/' . $module->slug,
            '/forum',
            '/forum/' . $post->id,
        ];

        foreach ($routes as $uri) {
            $this->actingAs($user)->get($uri)->assertOk();
        }
    }

    public function test_ai_tools_generate_and_save_to_ai_histories(): void
    {
        config(['services.groq.api_key' => null]);
        config(['services.gemini.api_key' => null]);
        config(['services.ollama.url' => 'http://127.0.0.1:19999']);
        Http::fake(['*' => Http::response([], 500)]);

        $user = User::factory()->create(['role' => 'user', 'business_name' => 'Skena Studio']);

        $this->actingAs($user)->post('/ai/business-idea', [
            'capital' => 5000000,
            'interest' => 'Matcha & Streetwear',
            'target_market' => 'Mahasiswa',
            'city' => 'Bandung',
        ])->assertRedirect('/ai/business-idea');

        $this->actingAs($user)->post('/ai/swot-analyzer', [
            'business_or_product' => 'Skena Studio',
            'competitor_description' => 'Brand distro massal',
        ])->assertRedirect('/ai/swot-analyzer');

        $this->assertSame(2, AiHistory::where('user_id', $user->id)->count());
    }

    public function test_user_can_download_financial_report_pdf_and_excel(): void
    {
        $user = User::factory()->create(['role' => 'user', 'business_name' => 'Kopi Report']);

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'income',
            'category' => 'Penjualan',
            'amount' => 350000,
            'description' => 'Order kasir harian',
            'transaction_date' => now()->toDateString(),
        ]);

        $pdfRes = $this->actingAs($user)->get('/reports/export/pdf');
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));

        $excelRes = $this->actingAs($user)->get('/reports/export/excel');
        $excelRes->assertOk();
        $this->assertStringContainsString(
            'spreadsheetml',
            (string) $excelRes->headers->get('content-type')
        );
    }

    public function test_admin_panel_and_academy_crud_are_protected_by_role_middleware(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get('/admin/panel')->assertForbidden();
        $this->actingAs($user)->post('/academy', [
            'title' => 'Unauthorized',
            'category' => 'Test',
            'read_time_minutes' => 3,
            'content' => 'Blocked',
        ])->assertForbidden();

        $this->actingAs($admin)->get('/admin/panel')->assertOk();
        $this->actingAs($admin)->post('/academy', [
            'title' => 'Pajak UMKM 0.5 Persen',
            'category' => 'Pajak & Legal',
            'read_time_minutes' => 4,
            'content' => 'Panduan PPh Final UMKM 0.5% untuk Gen Z.',
        ])->assertRedirect('/academy');

        $this->assertDatabaseHas('academy_modules', [
            'title' => 'Pajak UMKM 0.5 Persen',
            'slug' => 'pajak-umkm-05-persen',
        ]);
    }

    public function test_user_can_upvote_and_comment_in_forum(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $post = ForumPost::create([
            'user_id' => $user->id,
            'title' => 'Diskusi Margin Shopee',
            'body' => 'Bagaimana setting harga?',
            'tag' => 'Pricing Strategy',
            'upvotes' => 5,
        ]);

        $this->actingAs($user)->post("/forum/{$post->id}/upvote")->assertRedirect();
        $this->assertSame(6, $post->fresh()->upvotes);

        $this->actingAs($user)->post("/forum/{$post->id}/comments", [
            'comment' => 'Pakai kalkulator C-02 Smart Pricing!',
        ])->assertRedirect("/forum/{$post->id}");

        $this->assertDatabaseHas('forum_comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'comment' => 'Pakai kalkulator C-02 Smart Pricing!',
        ]);
    }
}
