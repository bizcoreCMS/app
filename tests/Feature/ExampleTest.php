<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\PublicWebsiteSeeder;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PublicWebsiteSeeder::class);
    }

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('BIZCORE')
            ->assertSee('Everything You Need. One Hub.')
            ->assertSee('Sign-up paused')
            ->assertSee('Sign in')
            ->assertSee('rel="canonical"', false);
    }
}
