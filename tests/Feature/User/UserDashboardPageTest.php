<?php

namespace Tests\Feature\User;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Appointment;

class UserDashboardPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the dashboard page renders successfully.
     */
    public function testDashboardPageRendersSuccessfully()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the dashboard page
        $response = $this->get(route('user.dashboard'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the page contains the welcome message
        $response->assertSee('Welcome back, ' . $user->name);
        $response->assertSee('Manage your dental appointments and health information all in one place.');
    }

    /**
     * Test that the empty state is displayed when there are no upcoming appointments.
     */
    public function testEmptyStateIsDisplayedWhenNoUpcomingAppointments()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the dashboard page
        $response = $this->get(route('user.dashboard'));

        // Assert the response contains the empty state message
        $response->assertSee('No Upcoming Appointments');
        $response->assertSee('Book Now');
    }

    /**
     * Test that upcoming appointments are displayed.
     */
    public function testUpcomingAppointmentsAreDisplayed()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create an upcoming appointment
        $appointment = Appointment::factory()->create([
            'user_id' => $user->id,
            'appointment_date' => now()->addDays(2),
            'appointment_time' => '10:00 AM',
            'status' => 'pending',
        ]);

        // Send a GET request to the dashboard page
        $response = $this->get(route('user.dashboard'));

        // Assert the response contains the upcoming appointment details
        $response->assertSee($appointment->appointment_date->format('M d, Y'));
        $response->assertSee('10:00 AM');
        $response->assertSee('Pending');
        $response->assertSee('Details');
    }

    /**
     * Test that the dental health tips are displayed.
     */
    public function testDentalHealthTipsAreDisplayed()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the dashboard page
        $response = $this->get(route('user.dashboard'));

        // Assert the response contains the dental health tips
        $response->assertSee('Brush Twice Daily');
        $response->assertSee('Floss Daily');
        $response->assertSee('Regular Dental Visits');
        $response->assertSee('Healthy Diet');
    }

    /**
     * Test that unauthenticated users cannot access the dashboard page.
     */
    public function testUnauthenticatedUsersCannotAccessDashboardPage()
    {
        // Send a GET request to the dashboard page without authentication
        $response = $this->get(route('user.dashboard'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that the profile completion alert is displayed when the profile is incomplete.
     */
    public function testProfileCompletionAlertIsDisplayedWhenProfileIsIncomplete()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Mock the API response for profile completion
        $this->mockApiResponse('user.api.check.patient', ['isPatient' => false]);

        // Send a GET request to the dashboard page
        $response = $this->get(route('user.dashboard'));

        // Assert the response contains the profile completion alert
        $response->assertSee('Incomplete Profile');
        $response->assertSee('Please fill in all required data about you to proceed smoothly.');
    }

    /**
     * Mock an API response for a given route.
     *
     * @param string $route
     * @param array $data
     */
    private function mockApiResponse(string $route, array $data)
    {
        $this->mock(\Illuminate\Contracts\Routing\ResponseFactory::class, function ($mock) use ($route, $data) {
            $mock->shouldReceive('json')
                ->with($data)
                ->andReturn(response()->json($data));
        });
    }
}
