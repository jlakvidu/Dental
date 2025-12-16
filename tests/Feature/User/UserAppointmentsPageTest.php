<?php

namespace Tests\Feature\User;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Appointment;

class UserAppointmentsPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the appointments page renders successfully.
     */
    public function testAppointmentsPageRendersSuccessfully()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the appointments page
        $response = $this->get(route('user.appointments'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the page contains the header and description
        $response->assertSee('My Appointments');
        $response->assertSee('View and manage all your dental appointments.');
    }

    /**
     * Test that the appointments page displays the correct stats.
     */
    public function testAppointmentsPageDisplaysCorrectStats()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create appointments with different statuses
        Appointment::factory()->create(['user_id' => $user->id, 'status' => 'pending']);
        Appointment::factory()->create(['user_id' => $user->id, 'status' => 'confirmed']);
        Appointment::factory()->create(['user_id' => $user->id, 'status' => 'cancelled']);

        // Send a GET request to the appointments page
        $response = $this->get(route('user.appointments'));

        // Assert the response contains the correct stats
        $response->assertSee('Total Appointments');
        $response->assertSee('3');
        $response->assertSee('Upcoming');
        $response->assertSee('1');
        $response->assertSee('Confirmed');
        $response->assertSee('1');
    }

    /**
     * Test that the appointments page handles no appointments gracefully.
     */
    public function testAppointmentsPageHandlesNoAppointmentsGracefully()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the appointments page
        $response = $this->get(route('user.appointments'));

        // Assert the response contains the empty state message
        $response->assertSee('No Appointments Found');
        $response->assertSee('Book Your First Appointment');
    }

    /**
     * Test that the search functionality works on the appointments page.
     */
    public function testSearchFunctionalityWorksOnAppointmentsPage()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create appointments with specific notes
        Appointment::factory()->create(['user_id' => $user->id, 'notes' => 'Follow-up required']);
        Appointment::factory()->create(['user_id' => $user->id, 'notes' => 'Routine check-up']);

        // Send a GET request to the appointments page with a search term
        $response = $this->get(route('user.appointments', ['search' => 'Follow-up']));

        // Assert the response contains the matching appointment
        $response->assertSee('Follow-up required');
    }

    /**
     * Test that unauthenticated users cannot access the appointments page.
     */
    public function testUnauthenticatedUsersCannotAccessAppointmentsPage()
    {
        // Send a GET request to the appointments page without authentication
        $response = $this->get(route('user.appointments'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that the appointment details modal displays correctly.
     */
    public function testAppointmentDetailsModalDisplaysCorrectly()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create an appointment
        $appointment = Appointment::factory()->create([
            'user_id' => $user->id,
            'appointment_date' => '2025-05-17', // Set a specific date
            'appointment_time' => '10:00 AM',
            'status' => 'pending',
            'notes' => 'Bring previous reports',
        ]);

        // Send a GET request to the appointments page
        $response = $this->get(route('user.appointments'));
        $response->assertSee('10:00 AM');
        $response->assertSee('Pending');
        $response->assertSee('Bring previous reports');
    }
}
