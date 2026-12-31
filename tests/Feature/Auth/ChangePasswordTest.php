<?php

namespace Tests\Feature\Auth;

use App\Models\Administrator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    private const OLD_PASSWORD = 'old-password-123';

    private const NEW_PASSWORD = 'new-password-12345';

    public function test_guests_cannot_change_the_password(): void
    {
        $this->post(route('password.reset.process'), [
            'old_password' => self::OLD_PASSWORD,
            'new_password' => self::NEW_PASSWORD,
            'confirm_password' => self::NEW_PASSWORD,
        ])->assertRedirect(route('login'));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $admin = Administrator::factory()->create(['password' => self::OLD_PASSWORD]);

        $this->actingAs($admin)
            ->post(route('password.reset.process'), [
                'old_password' => 'not-the-current-password',
                'new_password' => self::NEW_PASSWORD,
                'confirm_password' => self::NEW_PASSWORD,
            ])
            ->assertSessionHasErrors('old_password');

        $this->assertTrue(Hash::check(self::OLD_PASSWORD, $admin->fresh()->password));
    }

    public function test_new_password_must_be_at_least_twelve_characters(): void
    {
        $admin = Administrator::factory()->create(['password' => self::OLD_PASSWORD]);

        $this->actingAs($admin)
            ->post(route('password.reset.process'), [
                'old_password' => self::OLD_PASSWORD,
                'new_password' => 'short-1',
                'confirm_password' => 'short-1',
            ])
            ->assertSessionHasErrors('new_password');
    }

    public function test_new_password_must_differ_from_the_old_password(): void
    {
        $admin = Administrator::factory()->create(['password' => self::OLD_PASSWORD]);

        $this->actingAs($admin)
            ->post(route('password.reset.process'), [
                'old_password' => self::OLD_PASSWORD,
                'new_password' => self::OLD_PASSWORD,
                'confirm_password' => self::OLD_PASSWORD,
            ])
            ->assertSessionHasErrors('new_password');
    }

    public function test_confirmation_must_match_the_new_password(): void
    {
        $admin = Administrator::factory()->create(['password' => self::OLD_PASSWORD]);

        $this->actingAs($admin)
            ->post(route('password.reset.process'), [
                'old_password' => self::OLD_PASSWORD,
                'new_password' => self::NEW_PASSWORD,
                'confirm_password' => 'different-password-999',
            ])
            ->assertSessionHasErrors('confirm_password');
    }

    public function test_password_is_changed_once_and_hashed_exactly_once(): void
    {
        $admin = Administrator::factory()->create(['password' => self::OLD_PASSWORD]);

        $this->actingAs($admin)
            ->post(route('password.reset.process'), [
                'old_password' => self::OLD_PASSWORD,
                'new_password' => self::NEW_PASSWORD,
                'confirm_password' => self::NEW_PASSWORD,
            ])
            ->assertRedirect(route('password.reset'))
            ->assertSessionHas('message_success', 'Your password has been changed.');

        $storedHash = $admin->fresh()->password;

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $storedHash));
        $this->assertFalse(Hash::check(self::OLD_PASSWORD, $storedHash));
        // A double-hashed value would not verify against the plain-text password.
        $this->assertFalse(Hash::check($storedHash, $storedHash));
    }

    public function test_current_device_stays_logged_in_after_the_password_change(): void
    {
        $admin = Administrator::factory()->create(['password' => self::OLD_PASSWORD]);

        $this->actingAs($admin)
            ->post(route('password.reset.process'), [
                'old_password' => self::OLD_PASSWORD,
                'new_password' => self::NEW_PASSWORD,
                'confirm_password' => self::NEW_PASSWORD,
            ]);

        // logoutOtherDevices() updates the password marker in the current session, so the next request is still authenticated.
        $this->get(route('password.reset'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_session_with_the_old_password_hash_is_logged_out(): void
    {
        $admin = Administrator::factory()->create(['password' => self::OLD_PASSWORD]);

        // Simulates another device whose session still holds the pre-change password hash.
        $this->actingAs($admin)
            ->withSession(['password_hash_web' => 'stale-hash-from-another-device'])
            ->get(route('home'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
