<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaraAdminModuleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test basic application functionality.
     */
    public function test_basic_application_test(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
