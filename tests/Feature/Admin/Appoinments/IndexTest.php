<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the appointments index page renders correctly.
     */
    public function testAppointmentsIndexPageRendersSuccessfully()
    {
        $user = User::factory()->admin()->create(); // Create an admin user
        $this->actingAs($user); // Authenticate the admin user

        $response = $this->get(route('admin.appointments.index'));

        $response->assertStatus(200);
        $response->assertSee('Appointments Management'); // Check for the page title
        $response->assertSee('Pending'); // Check for the pending stats card
        $response->assertSee('Confirmed'); // Check for the confirmed stats card
        $response->assertSee('Cancelled'); // Check for the cancelled stats card
        $response->assertSee('Today'); // Check for the today stats card
        $response->assertSee('All Appointments'); // Check for the filter tabs
        $response->assertSee('New Appointment'); // Check for the new appointment button
    }
}
