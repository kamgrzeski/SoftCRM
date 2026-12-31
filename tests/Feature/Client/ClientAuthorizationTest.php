<?php

namespace Tests\Feature\Client;

use App\Enums\RoleType;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientAuthorizationTest extends TestCase
{
    use InteractsWithClients;
    use RefreshDatabase;

    private Administrator $owner;

    private Administrator $stranger;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prepareClientEnvironment();

        $this->owner = $this->makeAdministrator();
        $this->stranger = $this->makeAdministrator();
        $this->client = $this->makeClient($this->owner, ['full_name' => 'Owned Client Alpha', 'is_active' => true]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('clients.index'))->assertRedirect(route('login'));
    }

    public function test_owner_can_open_details_and_edit_form(): void
    {
        $this->actingAs($this->owner)
            ->get(route('clients.view', $this->client))
            ->assertOk();

        $this->actingAs($this->owner)
            ->get(route('clients.update.form', $this->client))
            ->assertOk();
    }

    public function test_other_user_gets_forbidden_on_details_and_edit_form(): void
    {
        $this->actingAs($this->stranger)
            ->get(route('clients.view', $this->client))
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->get(route('clients.update.form', $this->client))
            ->assertForbidden();
    }

    public function test_other_user_cannot_update_delete_or_toggle_the_client(): void
    {
        $this->actingAs($this->stranger)
            ->put(route('clients.update', $this->client), $this->validClientPayload(['full_name' => 'Hijacked']))
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->delete(route('clients.delete', $this->client))
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->post(route('clients.set.active', $this->client))
            ->assertForbidden();

        $this->client->refresh();

        $this->assertSame('Owned Client Alpha', $this->client->full_name);
        $this->assertNotSoftDeleted($this->client);
        $this->assertTrue($this->client->is_active);
    }

    public function test_user_type_list_only_shows_own_clients(): void
    {
        $this->makeClient($this->stranger, ['full_name' => 'Foreign Client Beta']);

        $this->actingAs($this->owner)
            ->get(route('clients.index'))
            ->assertOk()
            ->assertSee('Owned Client Alpha')
            ->assertDontSee('Foreign Client Beta');
    }

    public function test_admin_type_can_manage_any_client(): void
    {
        $admin = $this->makeAdministrator(RoleType::ADMIN_TYPE);

        $this->actingAs($admin)
            ->get(route('clients.view', $this->client))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('clients.update', $this->client), $this->validClientPayload(['full_name' => 'Managed By Admin']))
            ->assertRedirect(route('clients.index'));

        $this->assertSame('Managed By Admin', $this->client->fresh()->full_name);
    }

    public function test_admin_type_list_shows_clients_of_all_owners(): void
    {
        $admin = $this->makeAdministrator(RoleType::ADMIN_TYPE);
        $this->makeClient($this->stranger, ['full_name' => 'Foreign Client Beta']);

        $this->actingAs($admin)
            ->get(route('clients.index'))
            ->assertOk()
            ->assertSee('Owned Client Alpha')
            ->assertSee('Foreign Client Beta');
    }
}
