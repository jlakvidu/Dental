<?php

namespace Tests\Unit\Controllers\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpControllerTest extends TestCase
{
    use RefreshDatabase; // Ensure database migrations are run before each test

    public function test_index_displays_help_page()
    {
        $user = User::factory()->create(); // Create a test user
        $this->actingAs($user); // Authenticate the test user

        $response = $this->get(route('user.help'));

        $response->assertStatus(200);
        $response->assertViewIs('user.help.index');
    }
}
