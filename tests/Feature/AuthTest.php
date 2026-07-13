<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_for_valid_credentials(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonStructure(['data' => ['token', 'user' => ['id', 'email', 'role']]]);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create(['email' => 'admin@example.test']);

        $this->postJson('/api/auth/login', [
            'email' => 'admin@example.test',
            'password' => 'wrong-password',
        ])->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_login_requires_totp_when_two_factor_confirmed(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';
        $user = User::factory()->admin()->withConfirmedTwoFactor($secret)->create([
            'email' => '2fa@example.test',
            'password' => 'password',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertStatus(422)
            ->assertJsonPath('errors.two_factor_required', true);

        $code = app(TotpService::class)->currentCode($secret);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'two_factor_code' => $code,
            'device_name' => 'phpunit',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_me_and_logout(): void
    {
        $user = User::factory()->staff()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);

        $this->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logged out successfully');
    }

    public function test_enable_and_confirm_two_factor(): void
    {
        $user = User::factory()->admin()->create();
        Sanctum::actingAs($user);

        $enable = $this->postJson('/api/auth/2fa/enable')->assertOk();
        $secret = $enable->json('data.secret');
        $this->assertNotEmpty($secret);

        $code = app(TotpService::class)->currentCode($secret);

        $this->postJson('/api/auth/2fa/confirm', ['code' => $code])
            ->assertOk()
            ->assertJsonPath('data.two_factor_enabled', true);

        $user->refresh();
        $this->assertTrue($user->two_factor_enabled);
        $this->assertNotNull($user->two_factor_confirmed_at);
    }
}
