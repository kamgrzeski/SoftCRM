<?php

namespace Tests\Feature\Client;

use App\Enums\RoleType;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Shared helpers for client feature tests.
 */
trait InteractsWithClients
{
    /**
     * Seed the settings used by the client views and fake the external GeoIP lookup used by system logs.
     */
    protected function prepareClientEnvironment(): void
    {
        DB::table('settings')->insert([
            ['key' => 'currency', 'value' => 'EUR', 'description' => 'currency', 'created_at' => now()],
            ['key' => 'pagination_size', 'value' => '20', 'description' => 'pagination size', 'created_at' => now()],
        ]);

        Http::fake(['ipwho.is/*' => Http::response(['success' => false], 200)]);
    }

    protected function makeAdministrator(RoleType $roleType = RoleType::USER_TYPE): Administrator
    {
        return Administrator::factory()->create(['role_type' => $roleType]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function makeClient(Administrator $owner, array $attributes = []): Client
    {
        return Client::factory()->create(array_merge(['admin_id' => $owner->id], $attributes));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validClientPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Jan Kowalski',
            'phone' => '+48123456789',
            'budget' => 1000,
            'section' => 'transport',
            'email' => 'jan.kowalski@example.com',
            'location' => 'Warszawa',
            'zip' => '00-001',
            'city' => 'Warszawa',
            'country' => 'Polska',
        ], $overrides);
    }
}
