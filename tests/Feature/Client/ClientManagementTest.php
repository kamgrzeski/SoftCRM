<?php

namespace Tests\Feature\Client;

use App\Models\Client;
use App\Models\SystemLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientManagementTest extends TestCase
{
    use InteractsWithClients;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prepareClientEnvironment();
    }

    public function test_store_creates_client_owned_by_the_administrator_and_writes_log(): void
    {
        $admin = $this->makeAdministrator();

        $this->actingAs($admin)
            ->post(route('clients.store'), $this->validClientPayload())
            ->assertRedirect(route('clients.index'))
            ->assertSessionHas('message_success');

        $this->assertDatabaseHas('clients', [
            'email' => 'jan.kowalski@example.com',
            'admin_id' => $admin->id,
        ]);
        $this->assertTrue(SystemLog::query()
            ->where('actions', 'ClientsModel has been added.')
            ->where('admin_id', $admin->id)
            ->exists());
    }

    public function test_update_saves_changes_and_writes_log(): void
    {
        $admin = $this->makeAdministrator();
        $client = $this->makeClient($admin);

        $this->actingAs($admin)
            ->put(route('clients.update', $client), $this->validClientPayload(['city' => 'Kraków']))
            ->assertRedirect(route('clients.index'))
            ->assertSessionHas('message_success');

        $this->assertSame('Kraków', $client->fresh()->city);
        $this->assertTrue(SystemLog::query()
            ->where('actions', 'ClientsModel has been updated.')
            ->where('admin_id', $admin->id)
            ->exists());
    }

    public function test_delete_soft_deletes_client_and_writes_log(): void
    {
        $admin = $this->makeAdministrator();
        $client = $this->makeClient($admin);

        $this->actingAs($admin)
            ->delete(route('clients.delete', $client))
            ->assertRedirect(route('clients.index'))
            ->assertSessionHas('message_success');

        $this->assertSoftDeleted('clients', ['id' => $client->id]);
        $this->assertTrue(SystemLog::query()
            ->where('actions', 'ClientsModel has been deleted.')
            ->where('admin_id', $admin->id)
            ->exists());
    }

    public function test_toggle_flips_active_status_and_writes_log(): void
    {
        $admin = $this->makeAdministrator();
        $client = $this->makeClient($admin, ['is_active' => true]);

        $this->actingAs($admin)
            ->post(route('clients.set.active', $client))
            ->assertRedirect()
            ->assertSessionHas('message_success');

        $this->assertFalse($client->fresh()->is_active);
        $this->assertTrue(SystemLog::query()
            ->where('actions', 'ClientsModel active status has been changed.')
            ->where('admin_id', $admin->id)
            ->exists());

        $this->actingAs($admin)
            ->post(route('clients.set.active', $client));

        $this->assertTrue(Client::query()->findOrFail($client->id)->is_active);
    }
}
