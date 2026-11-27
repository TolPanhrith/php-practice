<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_user_and_returns_201(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('email', 'new@example.com')
            ->assertJsonPath('email_sent', true);

        $this->assertDatabaseHas('users', ['email' => 'new@example.com', 'role' => 'customer']);
    }

    public function test_register_rejects_duplicate_email_with_json_error(): void
    {
        User::create([
            'name' => 'Existing',
            'email' => 'taken@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $this->postJson('/api/register', [
            'name' => 'Impostor',
            'email' => 'taken@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'The email has already been taken.');
    }

    public function test_api_errors_return_json_even_without_accept_header(): void
    {
        $this->call('POST', '/api/register', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'text/html',
        ], json_encode([
            'name' => 'No Password',
            'email' => 'nopass@example.com',
            'password_confirmation' => 'password123',
        ]))->assertStatus(422)
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_unknown_api_route_returns_json_not_html(): void
    {
        $this->call('GET', '/api/definitely-not-a-route', [], [], [], [
            'HTTP_ACCEPT' => 'text/html',
        ])->assertStatus(404)
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_failed_otp_email_does_not_overwrite_a_working_code(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Tol',
            'email' => 'tol@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $delivered = '111111';
        $user->update(['otp' => $delivered, 'otp_expires_at' => now()->addMinutes(10)]);

        Notification::shouldReceive('send')
            ->andThrow(new RuntimeException('SMTP is down'));

        $this->postJson('/api/resend-otp', ['email' => 'tol@example.com'])
            ->assertOk()
            ->assertJsonPath('email_sent', false);

        $this->assertSame($delivered, $user->fresh()->otp);
    }

    public function test_successful_otp_email_replaces_the_previous_code(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Tol',
            'email' => 'tol@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'otp' => '111111',
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $this->postJson('/api/resend-otp', ['email' => 'tol@example.com'])
            ->assertOk()
            ->assertJsonPath('email_sent', true);

        $this->assertNotSame('111111', $user->fresh()->otp);
    }

    public function test_login_returns_token(): void
    {
        User::create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'bob@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['user', 'token']);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $this->postJson('/api/login', [
            'email' => 'bob@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401);
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
    }

    public function test_me_returns_authenticated_user(): void
    {
        $user = User::create([
            'name' => 'Carol',
            'email' => 'carol@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('email', 'carol@example.com');
    }

    public function test_register_normalizes_email_to_lowercase(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Mixed Case',
            'email' => '  MiXeD.CaSe@Example.COM  ',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('email', 'mixed.case@example.com');

        $this->assertDatabaseHas('users', ['email' => 'mixed.case@example.com']);
        $this->assertDatabaseMissing('users', ['email' => 'MiXeD.CaSe@Example.COM']);
    }

    public function test_register_rejects_case_variant_of_verified_account(): void
    {
        User::create([
            'name' => 'Existing',
            'email' => 'taken@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $this->postJson('/api/register', [
            'name' => 'Impostor',
            'email' => 'TaKeN@Example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'The email has already been taken.');
    }

    public function test_login_is_case_insensitive_on_email(): void
    {
        $user = User::create([
            'name' => 'Casey',
            'email' => 'casey@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $this->postJson('/api/login', [
            'email' => 'CASEY@Example.COM',
            'password' => 'password123',
        ])->assertOk()
            ->assertJsonPath('user.id', $user->id);
    }

    public function test_update_profile_normalizes_email_to_lowercase(): void
    {
        $user = User::create([
            'name' => 'Profile',
            'email' => 'profile@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->putJson('/api/profile', [
                'name' => 'Profile',
                'email' => '  PROFILE@Example.COM ',
            ])
            ->assertOk()
            ->assertJsonPath('user.email', 'profile@example.com');
    }

    public function test_logout_invalidates_token(): void
    {
        $user = User::create([
            'name' => 'Dave',
            'email' => 'dave@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->refreshApplication();
        $this->withToken($token)->getJson('/api/me')->assertStatus(401);
    }
}
