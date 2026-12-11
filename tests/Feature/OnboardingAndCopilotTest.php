<?php

namespace Tests\Feature;

use App\Http\Controllers\AiAssistantController;
use App\Models\AcademyModule;
use App\Models\AiHistory;
use App\Models\Customer;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Target;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class OnboardingAndCopilotTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_onboarding_wizard_for_new_user_and_can_complete(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'has_seen_onboarding' => false,
            'business_name' => 'Kopi Test Lab',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('open: true', false)
            ->assertSee('[ ? GUIDE ]', false)
            ->assertSee('[ AI // COPILOT ]', false);

        $this->actingAs($user)
            ->postJson('/onboarding/complete')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'has_seen_onboarding' => true,
            ]);

        $this->assertTrue($user->fresh()->has_seen_onboarding);

        $this->actingAs($user->fresh())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('open: false', false);
    }

    public function test_ai_copilot_uses_database_and_page_context_when_offline(): void
    {
        config(['services.groq.api_key' => null]);
        config(['services.gemini.api_key' => null]);
        config(['services.ollama.url' => 'http://127.0.0.1:19999']);

        Http::fake([
            '*' => Http::response([], 500),
        ]);

        $user = User::factory()->create([
            'role' => 'user',
            'business_name' => 'Kopi Skena Telemetry',
            'business_category' => 'F&B',
        ]);

        Product::create([
            'user_id' => $user->id,
            'name' => 'Matcha Oat Latte',
            'sku' => 'KS-MOL-01',
            'stock' => 2,
            'min_stock_alert' => 5,
            'hpp_price' => 14000,
            'selling_price' => 32000,
            'marketplace_platform' => 'direct',
            'marketplace_fee_percent' => 0,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'income',
            'category' => 'Penjualan',
            'amount' => 1500000,
            'description' => 'Omzet harian',
            'transaction_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->postJson('/ai/copilot/chat', [
            'message' => 'Audit kesehatan keuanganku sekarang',
            'current_url' => '/calculators/pricing',
            'current_page' => 'C-02 // SMART PRICING',
        ]);

        $response->assertOk()
            ->assertJsonPath('engine', AiAssistantController::ENGINE_OFFLINE);

        $reply = $response->json('reply');
        $this->assertStringContainsString('Kopi Skena Telemetry', $reply);
        $this->assertStringContainsString('KS-MOL-01', $reply);
        $this->assertStringContainsString('/calculators/pricing', $reply);

        $this->assertDatabaseHas('ai_histories', [
            'user_id' => $user->id,
            'feature_type' => 'copilot_chat',
            'prompt_input' => '[/calculators/pricing] Audit kesehatan keuanganku sekarang',
        ]);
        $this->assertSame(1, AiHistory::where('user_id', $user->id)->count());
    }

    public function test_ai_copilot_sends_multi_turn_history_and_page_context_to_gemini(): void
    {
        config(['services.groq.api_key' => null]);
        config(['services.gemini.api_key' => 'test-gemini-key']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Untuk SKU TL-01 di Shopee, naikkan harga jadi Rp 165.000 agar margin tetap di atas 35%.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create([
            'role' => 'user',
            'business_name' => 'Thrift Lab ID',
        ]);

        $response = $this->actingAs($user)->postJson('/ai/copilot/chat', [
            'message' => 'Kalau dijual di Shopee gimana jadinya?',
            'current_url' => '/calculators/pricing',
            'current_page' => 'C-02 // SMART PRICING',
            'history' => [
                ['role' => 'user', 'text' => 'HPP kaosku Rp 77.000.'],
                ['role' => 'assistant', 'text' => 'Harga jual minimalnya Rp 120.000 untuk direct.'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('engine', AiAssistantController::ENGINE_GEMINI);

        Http::assertSent(function ($req) {
            $body = $req->data();
            $systemText = data_get($body, 'systemInstruction.parts.0.text', '');
            $contents = data_get($body, 'contents', []);

            return str_contains($req->url(), 'generativelanguage.googleapis.com')
                && str_contains($req->url(), 'key=test-gemini-key')
                && $req->hasHeader('x-goog-api-key', 'test-gemini-key')
                && data_get($body, 'generationConfig.maxOutputTokens') === 700
                && str_contains($systemText, 'M-Space Chief Strategy Officer')
                && str_contains($systemText, '/calculators/pricing')
                && count($contents) === 3
                && $contents[0]['role'] === 'user'
                && $contents[1]['role'] === 'model'
                && $contents[2]['role'] === 'user';
        });
    }

    public function test_ai_copilot_logs_gemini_error_and_falls_back_to_ollama(): void
    {
        config(['services.groq.api_key' => null]);
        config(['services.gemini.api_key' => 'bad-gemini-key']);
        config(['services.ollama.url' => 'http://127.0.0.1:11434']);

        Log::spy();

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'API key invalid']], 400),
            '127.0.0.1:11434/api/chat' => Http::response([
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Fallback sukses dari Ollama.',
                ],
            ], 200),
        ]);

        $user = User::factory()->create([
            'role' => 'user',
            'business_name' => 'Fallback Coffee',
        ]);

        $response = $this->actingAs($user)->postJson('/ai/copilot/chat', [
            'message' => 'Tes fallback',
        ]);

        $response->assertOk()
            ->assertJsonPath('engine', AiAssistantController::ENGINE_OLLAMA)
            ->assertJsonPath('reply', 'Fallback sukses dari Ollama.');

        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(function (string $msg, array $ctx) {
                return $msg === 'Gemini API Error'
                    && $ctx['status'] === 400
                    && str_contains((string) $ctx['body'], 'API key invalid');
            });
    }

    public function test_ai_copilot_falls_back_to_ollama_chat_with_multi_turn_memory(): void
    {
        config(['services.groq.api_key' => null]);
        config(['services.gemini.api_key' => null]);
        config(['services.ollama.url' => 'http://127.0.0.1:11434']);

        Http::fake([
            '127.0.0.1:11434/api/chat' => Http::response([
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Respon multi-turn dari Ollama lokal.',
                ],
            ], 200),
        ]);

        $user = User::factory()->create([
            'role' => 'user',
            'business_name' => 'Kopi Ollama',
        ]);

        $response = $this->actingAs($user)->postJson('/ai/copilot/chat', [
            'message' => 'Lanjutkan analisis tadi.',
            'current_url' => '/dashboard',
            'history' => [
                ['role' => 'user', 'text' => 'Cek cashflow aku'],
                ['role' => 'assistant', 'text' => 'Cashflow kamu positif.'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('engine', AiAssistantController::ENGINE_OLLAMA)
            ->assertJsonPath('reply', 'Respon multi-turn dari Ollama lokal.');
    }

    public function test_placeholder_gemini_key_skips_gemini_and_uses_ollama_model(): void
    {
        config(['services.groq.api_key' => null]);
        config(['services.gemini.api_key' => 'TempelKey_uw4Q_KamuDiSini']);
        config(['services.ollama.url' => 'http://127.0.0.1:11434']);
        config(['services.ollama.model' => 'hermes3:latest']);

        Http::fake([
            '127.0.0.1:11434/api/chat' => Http::response([
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Direct Ollama Hermes3 response.',
                ],
            ], 200),
        ]);

        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->postJson('/ai/copilot/chat', [
            'message' => 'Halo Hermes3',
            'history' => [
                ['role' => 'user', 'text' => 'Pesan 1'],
                ['role' => 'assistant', 'text' => 'Balasan 1'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('engine', AiAssistantController::ENGINE_OLLAMA)
            ->assertJsonPath('reply', 'Direct Ollama Hermes3 response.');

        Http::assertNotSent(fn ($req) => str_contains($req->url(), 'generativelanguage.googleapis.com'));
        Http::assertSent(function ($req) {
            return str_contains($req->url(), '/api/chat')
                && data_get($req->data(), 'model') === 'hermes3:latest'
                && data_get($req->data(), 'keep_alive') === '30m'
                && data_get($req->data(), 'options.num_predict') === 350
                && data_get($req->data(), 'options.temperature') === 0.6
                && count(data_get($req->data(), 'messages', [])) === 4;
        });
    }

    public function test_database_seeder_only_creates_two_owner_accounts_and_five_academy_modules(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, User::count());
        $this->assertSame(5, AcademyModule::count());
        $this->assertSame(0, Product::count());
        $this->assertSame(0, Transaction::count());
        $this->assertSame(0, Customer::count());
        $this->assertSame(0, Invoice::count());
        $this->assertSame(0, Target::count());
        $this->assertSame(0, AiHistory::count());
        $this->assertSame(0, ForumPost::count());
        $this->assertSame(0, ForumComment::count());

        $this->assertDatabaseHas('users', [
            'email' => 'dev@mspace.id',
            'role' => 'admin',
            'has_seen_onboarding' => true,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'maulana@mspace.id',
            'role' => 'user',
            'has_seen_onboarding' => false,
        ]);
    }

    public function test_ai_copilot_uses_groq_as_primary_engine_when_configured(): void
    {
        config(['services.groq.api_key' => 'gsk_test_key_123']);
        config(['services.groq.model' => 'llama-3.3-70b-versatile']);

        Http::fake([
            'api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'role' => 'assistant',
                            'content' => 'Strategi pricing Groq Llama 3.3 siap dieksekusi!',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create([
            'role' => 'user',
            'business_name' => 'Groq Venture',
        ]);

        $response = $this->actingAs($user)->postJson('/ai/copilot/chat', [
            'message' => 'Beri saran pricing cepat',
            'history' => [
                ['role' => 'user', 'text' => 'Halo CSO'],
                ['role' => 'assistant', 'text' => 'Halo! Ada yang bisa dibantu?'],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('engine', AiAssistantController::ENGINE_GROQ)
            ->assertJsonPath('reply', 'Strategi pricing Groq Llama 3.3 siap dieksekusi!');

        Http::assertSent(function ($req) {
            $body = $req->data();

            return $req->url() === 'https://api.groq.com/openai/v1/chat/completions'
                && $req->hasHeader('Authorization', 'Bearer gsk_test_key_123')
                && data_get($body, 'model') === 'llama-3.3-70b-versatile'
                && data_get($body, 'temperature') === 0.7
                && data_get($body, 'max_tokens') === 800
                && count(data_get($body, 'messages', [])) === 4;
        });
    }

    public function test_groq_failure_falls_back_to_local_ollama_with_keep_alive(): void
    {
        config(['services.groq.api_key' => 'gsk_invalid_or_offline']);
        config(['services.gemini.api_key' => null]);
        config(['services.ollama.url' => 'http://127.0.0.1:11434']);

        Http::fake([
            'api.groq.com/*' => Http::response(['error' => 'Unauthorized'], 401),
            '127.0.0.1:11434/api/chat' => Http::response([
                'message' => [
                    'role' => 'assistant',
                    'content' => 'Fallback sukses ke Ollama lokal.',
                ],
            ], 200),
        ]);

        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->postJson('/ai/copilot/chat', [
            'message' => 'Cek fallback',
        ]);

        $response->assertOk()
            ->assertJsonPath('engine', AiAssistantController::ENGINE_OLLAMA)
            ->assertJsonPath('reply', 'Fallback sukses ke Ollama lokal.');
    }
}
