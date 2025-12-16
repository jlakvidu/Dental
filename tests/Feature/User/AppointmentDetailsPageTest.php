<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\InvoiceTreatment;

class AppointmentDetailsPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that unauthenticated users cannot access the appointment details page.
     */
    public function testUnauthenticatedUsersCannotAccessAppointmentDetailsPage()
    {
        // Create an appointment
        $appointment = Appointment::factory()->create();

        // Send a GET request to the appointment details page without authentication
        $response = $this->get(route('user.appointment.details', $appointment->id));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
