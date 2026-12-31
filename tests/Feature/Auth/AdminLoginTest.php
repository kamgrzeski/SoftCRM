<?php

namespace Tests\Feature\Auth;

use App\Models\Administrator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-password-123';

    public function test_successful_login_regenerates_the_session_id(): void
    {
        $admin = Administrator::factory()->create(['password' => self::PASSWORD]);

        // Visiting the login form starts a session with an id that must not survive the login.
        $this->get(route('login'));
        $sessionIdBeforeLogin = session()->getId();

        $response = $this->post(route('login.process'), [
            'email' => $admin->email,
            'password' => self::PASSWORD,
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($sessionIdBeforeLogin, session()->getId());
    }

    public function test_failed_login_does_not_authenticate_the_user(): void
    {
        $admin = Administrator::factory()->create(['password' => self::PASSWORD]);

        $response = $this->post(route('login.process'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('message_error', 'Wrong email or password!');
        $this->assertGuest();
    }

    public function test_login_requires_a_valid_email_and_string_password(): void
    {
        $response = $this->post(route('login.process'), [
            'email' => 'not-an-email',
            'password' => ['array-instead-of-string'],
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_attempts_per_minute(): void
    {
        $admin = Administrator::factory()->create(['password' => self::PASSWORD]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('login.process'), [
                'email' => $admin->email,
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post(route('login.process'), [
            'email' => $admin->email,
            'password' => self::PASSWORD,
        ])->assertStatus(429);

        $this->assertGuest();
    }

    public function test_login_form_itself_is_not_throttled(): void
    {
        for ($attempt = 1; $attempt <= 10; $attempt++) {
            $this->get(route('login'))->assertOk();
        }
    }
}
