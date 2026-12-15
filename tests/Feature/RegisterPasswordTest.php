<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterPasswordTest extends TestCase
{
    use RefreshDatabase;

    private const STRONG_PASSWORD = 'Abcdefgh1';

    private function payload(string $password): array
    {
        return [
            'name' => 'Camille Dupont',
            'email' => 'camille@exemple.fr',
            'password' => $password,
            'password_confirmation' => $password,
            'conditions' => '1',
        ];
    }

    public function test_register_page_lists_fixed_password_requirements(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertSee('8 caractères minimum');
        $response->assertSee('Une lettre majuscule');
        $response->assertSee('Une lettre minuscule');
        $response->assertSee('Au moins un chiffre');
        // Affichage fixe : aucun état coché/décoché piloté par du JavaScript.
        $response->assertDontSee('data-password-rule', false);
        $response->assertDontSee('règle remplie');
        $response->assertDontSee('règle non remplie');
    }

    public function test_registration_rejects_password_without_uppercase_and_digit(): void
    {
        // 8 caractères : la longueur passe, mais ni majuscule ni chiffre.
        $response = $this->post(route('register.store'), $this->payload('abcdefgh'));

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'camille@exemple.fr']);
        $this->assertGuest();
    }

    public function test_registration_accepts_password_fulfilling_all_requirements(): void
    {
        $response = $this->post(route('register.store'), $this->payload(self::STRONG_PASSWORD));

        $response->assertRedirect(route('home'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'camille@exemple.fr']);
        $this->assertAuthenticated();
    }
}
