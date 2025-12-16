<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Patient;
use Carbon\Carbon;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the admin dashboard renders successfully.
     */
    public function testAdminDashboardRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Send a GET request to the admin dashboard route
        $response = $this->get(route('admin.dashboard'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the response contains expected sections
        $response->assertSee('Welcome back,');
        $response->assertSee('Total Patients');
    }

    /**
     * Test that unauthorized users cannot access the admin dashboard.
     */
    public function testUnauthorizedUserCannotAccessAdminDashboard()
    {
        // Create a regular user and authenticate
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        // Send a GET request to the admin dashboard route
        $response = $this->get(route('admin.dashboard'));

        // Assert the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }

    /**
     * Test that unauthenticated users are redirected to the login page.
     */
    public function testUnauthenticatedUserIsRedirectedToLogin()
    {
        // Send a GET request to the admin dashboard route without authentication
        $response = $this->get(route('admin.dashboard'));

        // Assert the response status is 302 (Redirect)
        $response->assertStatus(302);

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that the dashboard displays correct stats.
     */
    public function testDashboardDisplaysCorrectStats()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create sample data
        Patient::factory()->count(10)->create();
        Appointment::factory()->count(5)->create(['appointment_date' => Carbon::today()]);
        Invoice::factory()->count(3)->create(['totalAmount' => 5000, 'advanceAmount' => 3000]);

        // Send a GET request to the admin dashboard route
        $response = $this->get(route('admin.dashboard'));

        // Assert the response contains correct stats
        $response->assertSee('Total Patients');
        $response->assertSee('10');
        $response->assertSee('5');
        $response->assertSee('Monthly Revenue');

    }
}
