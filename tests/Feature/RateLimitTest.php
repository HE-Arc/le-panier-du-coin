<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_limiter_blocks_after_120_requests(): void
    {
        $first = $this->get('/');
        $first->assertOk();
        $first->assertHeader('X-RateLimit-Limit', '120');

        for ($i = 2; $i <= 120; $i++) {
            $this->get('/')->assertOk();
        }

        $blocked = $this->get('/');
        $blocked->assertStatus(429);
        $blocked->assertHeader('X-RateLimit-Limit', '120');
    }

    public function test_auth_limiter_blocks_after_five_failed_logins(): void
    {
        $credentials = [
            'email' => 'nobody@example.com',
            'password' => 'wrong-password',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $this->post('/connexion', $credentials)->assertStatus(302);
        }

        $blocked = $this->post('/connexion', $credentials);
        $blocked->assertStatus(429);
        $blocked->assertHeader('X-RateLimit-Limit', '5');
    }

    public function test_write_limiter_is_per_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Payload invalide : chaque requête autorisée redirige (302) sans créer d'article.
        for ($i = 1; $i <= 30; $i++) {
            $this->post('/annonces', [])->assertStatus(302);
        }

        $blocked = $this->post('/annonces', []);
        $blocked->assertStatus(429);
        $blocked->assertHeader('X-RateLimit-Limit', '30');

        $this->assertDatabaseCount('articles', 0);

        // Un autre utilisateur dispose de son propre compteur.
        $other = User::factory()->create();
        $this->actingAs($other)
            ->post('/annonces', [])
            ->assertStatus(302);
    }

    public function test_health_endpoint_is_not_rate_limited(): void
    {
        for ($i = 1; $i <= 121; $i++) {
            $this->get('/up')->assertOk();
        }
    }
}
