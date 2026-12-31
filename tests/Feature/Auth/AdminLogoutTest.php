<?php

namespace Tests\Feature\Auth;

use App\Models\Administrator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_via_get_is_not_allowed(): void
    {
        $admin = Administrator::factory()->create();

        $this->actingAs($admin)
            ->get('logout')
            ->assertStatus(405);

        $this->assertAuthenticatedAs($admin);
    }

    public function test_logout_via_post_logs_out_and_invalidates_the_session(): void
    {
        $admin = Administrator::factory()->create();

        $response = $this->actingAs($admin)
            ->withSession(['marker' => 'value-before-logout'])
            ->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('message_success', 'You have been logged out from system.');
        $response->assertSessionMissing('marker');
        $this->assertGuest();
    }
}
