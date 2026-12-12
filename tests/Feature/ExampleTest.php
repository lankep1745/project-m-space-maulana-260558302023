<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Public pages render cleanly for guests without redirecting to login.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertOk()->assertSee('Daftar Gratis');
        $this->get('/fitur')->assertOk();
        $this->get('/preview')->assertOk();
        $this->get('/tentang')->assertOk();
    }

    /**
     * Authenticated users see the dashboard CTA on the public landing navbar.
     */
    public function test_authenticated_users_see_dashboard_button_on_public_navbar(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Masuk ke Dashboard');
    }
}
