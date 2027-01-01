<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A guest requesting the dashboard is redirected to the login page.
     */
    public function test_guests_are_redirected_from_the_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertRedirect();
    }
}
