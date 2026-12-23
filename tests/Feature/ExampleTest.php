<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('BIZCORE')
            ->assertSee('Everything You Need. One Hub.')
            ->assertSee('Toggle Alpine.js')
            ->assertSee('System theme')
            ->assertSee('data-theme-control', false)
            ->assertSee('role="tablist"', false)
            ->assertSee('aria-labelledby="accessibility-dialog-title"', false);
    }
}
