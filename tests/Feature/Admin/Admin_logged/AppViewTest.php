<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User; // Import the User model
use Illuminate\Foundation\Testing\RefreshDatabase;

class AppViewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the admin app layout renders correctly.
     */
    public function testAdminAppLayoutRendersSuccessfully()
    {
        $user = User::factory()->admin()->create(); // Create an admin user
        $this->actingAs($user); // Authenticate the admin user

        $response = $this->get('/admin/dashboard'); // Adjust the route if necessary

        $response->assertStatus(200);
        $response->assertSee('Dashboard'); // Check for the dashboard link
        $response->assertSee('Patient Management'); // Check for the sidebar group header
        $response->assertSee('Invoices'); // Check for the financial section
        $response->assertSee('All Appointments'); // Check for the appointments section
        $response->assertSee('Notifications'); // Check for the notification bell
        $response->assertSee('Logout'); // Check for the logout link
    }

    /**
     * Test that the sidebar contains expected links.
     */
    public function testSidebarContainsExpectedLinks()
    {
        $user = User::factory()->admin()->create(); // Create an admin user
        $this->actingAs($user); // Authenticate the admin user

        $response = $this->get('/admin/dashboard'); // Adjust the route if necessary

        $response->assertSee('Dashboard');
        $response->assertSee('Search Patient');
        $response->assertSee('Patient List');
        $response->assertSee('Invoices');
        $response->assertSee('Reports');
        $response->assertSee('All Appointments');
    }

    /**
     * Test that the navbar contains expected elements.
     */
    public function testNavbarContainsExpectedElements()
    {
        $user = User::factory()->admin()->create(); // Create an admin user
        $this->actingAs($user); // Authenticate the admin user

        $response = $this->get('/admin/dashboard'); // Adjust the route if necessary

        $response->assertStatus(200);
        $response->assertSee('Notifications');
        $response->assertSee('Welcome Back!');
        $response->assertSee('Logout');
    }
}
