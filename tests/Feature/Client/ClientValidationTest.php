<?php

namespace Tests\Feature\Client;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientValidationTest extends TestCase
{
    use InteractsWithClients;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prepareClientEnvironment();
    }

    public function test_section_must_be_one_of_the_known_options(): void
    {
        $admin = $this->makeAdministrator();

        $this->actingAs($admin)
            ->post(route('clients.store'), $this->validClientPayload(['section' => 'unknown']))
            ->assertSessionHasErrors('section');

        $this->assertDatabaseCount('clients', 0);
    }

    public function test_budget_cannot_be_negative(): void
    {
        $admin = $this->makeAdministrator();

        $this->actingAs($admin)
            ->post(route('clients.store'), $this->validClientPayload(['budget' => -5]))
            ->assertSessionHasErrors('budget');

        $this->assertDatabaseCount('clients', 0);
    }

    public function test_email_must_be_valid_on_update(): void
    {
        $admin = $this->makeAdministrator();
        $client = $this->makeClient($admin);

        $this->actingAs($admin)
            ->put(route('clients.update', $client), $this->validClientPayload(['email' => 'not-an-email']))
            ->assertSessionHasErrors('email');
    }
}
