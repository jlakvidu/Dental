<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the admin layout renders successfully for an authenticated admin user.
     */
    public function testAdminLayoutRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Send a GET request to a route that uses the admin layout
        $response = $this->get(route('admin.patient.index'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the layout contains expected navigation links
        $response->assertSee('Patients');
        $response->assertSee('Reports');
        $response->assertSee('Invoice');
        $response->assertSee('Appointments');
    }

    /**
     * Test that unauthorized users cannot access admin routes.
     */
    public function testUnauthorizedUserCannotAccessAdminRoutes()
    {
        // Create a regular user and authenticate
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        // Send a GET request to an admin route
        $response = $this->get(route('admin.patient.index'));

        // Assert the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }

    /**
     * Test that unauthenticated users are redirected to the login page.
     */
    public function testUnauthenticatedUserIsRedirectedToLogin()
    {
        // Send a GET request to an admin route without authentication
        $response = $this->get(route('admin.patient.index'));

        // Assert the response status is 302 (Redirect)
        $response->assertStatus(302);

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
