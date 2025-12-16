<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class NavigationLayoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the navigation layout renders successfully for an authenticated user.
     */
    public function testNavigationLayoutRendersSuccessfully()
    {
        // Create a user and authenticate
        $user = User::factory()->create(['role' => 'admin']); // Ensure the user has the correct role
        $this->actingAs($user);

        // Send a GET request to the admin dashboard route
        $response = $this->get(route('admin.dashboard'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the navigation contains expected elements
        $response->assertSee('Dashboard');
        $response->assertSee($user->name);
    }

    /**
     * Test that unauthenticated users are redirected to the login page.
     */
    public function testUnauthenticatedUserIsRedirectedToLogin()
    {
        // Send a GET request to a route that uses the navigation layout without authentication
        $response = $this->get(route('admin.dashboard'));

        // Assert the response status is 302 (Redirect)
        $response->assertStatus(302);

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
