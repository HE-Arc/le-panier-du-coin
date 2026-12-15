<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_PASSWORD = 'Nouveau-Mdp-Correct123!';

    public function test_valid_email_sends_reset_notification_with_token_only_url(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $actionUrl = null;

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertSentTo(
            $user,
            ResetPassword::class,
            function (ResetPassword $notification) use ($user, &$actionUrl): bool {
                $actionUrl = $notification->toMail($user)->actionUrl;

                return true;
            },
        );

        $this->assertNotNull($actionUrl);
        $this->assertStringContainsString('/reinitialiser-mot-de-passe/', (string) parse_url($actionUrl, PHP_URL_PATH));
        $this->assertStringNotContainsString('email=', $actionUrl);
        $this->assertStringNotContainsString($user->email, $actionUrl);
    }

    public function test_unknown_email_gets_same_generic_status_and_no_notification(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'personne@exemple.fr'])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertNothingSent();
    }

    public function test_user_can_reset_password_with_sent_link(): void
    {
        $user = User::factory()->create();
        $token = $this->requestResetToken($user);

        $this->get(route('password.reset', ['token' => $token]))
            ->assertOk()
            ->assertSee($token);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', __('passwords.reset'));

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $user->fresh()->password));
        $this->assertFalse(Hash::check('password', $user->fresh()->password));
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => self::NEW_PASSWORD,
        ])->assertSessionHasErrors('email');

        $this->assertFalse(Hash::check(self::NEW_PASSWORD, $user->fresh()->password));
    }

    public function test_password_reset_request_is_throttled_by_ip(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('password.email'), ['email' => "inconnu{$i}@exemple.fr"])
                ->assertRedirect();
        }

        $this->post(route('password.email'), ['email' => 'inconnu5@exemple.fr'])
            ->assertStatus(429);
    }

    public function test_reset_requires_confirmed_password(): void
    {
        $user = User::factory()->create();
        $token = $this->requestResetToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => self::NEW_PASSWORD,
            'password_confirmation' => 'Autre-Mdp-Different123!',
        ])->assertSessionHasErrors('password');

        $this->assertFalse(Hash::check(self::NEW_PASSWORD, $user->fresh()->password));
    }

    private function requestResetToken(User $user): string
    {
        Notification::fake();

        $token = null;

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Notification::assertSentTo(
            $user,
            ResetPassword::class,
            function (ResetPassword $notification) use ($user, &$token): bool {
                $path = parse_url($notification->toMail($user)->actionUrl, PHP_URL_PATH);
                $token = basename((string) $path);

                return true;
            },
        );

        $this->assertNotEmpty($token);

        return $token;
    }
}
