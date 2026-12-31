<?php

namespace Tests\Feature\Client;

use App\Models\Administrator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ClientIndexQueryCountTest extends TestCase
{
    use InteractsWithClients;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prepareClientEnvironment();
    }

    public function test_client_list_query_count_does_not_grow_with_the_number_of_clients(): void
    {
        $admin = $this->makeAdministrator();
        $this->makeClient($admin);
        $this->makeClient($admin);

        $fewClients = $this->countQueriesForClientList($admin);

        for ($i = 0; $i < 8; $i++) {
            $this->makeClient($admin);
        }

        $manyClients = $this->countQueriesForClientList($admin);

        $this->assertSame($fewClients, $manyClients, 'The client list runs extra queries per row (N+1).');
    }

    private function countQueriesForClientList(Administrator $admin): int
    {
        // First request warms up authentication so only the page queries are counted.
        $this->actingAs($admin)->get(route('clients.index'))->assertOk();

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($admin)->get(route('clients.index'))->assertOk();

        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }
}
