<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the edit appointment page renders correctly.
     */
    public function testEditAppointmentPageRendersSuccessfully()
    {
        $user = User::factory()->admin()->create(); // Create an admin user
        $this->actingAs($user); // Authenticate the admin user

        $appointment = Appointment::factory()->create(); // Create a test appointment

        $response = $this->get(route('admin.appointments.edit', $appointment->id));

        $response->assertStatus(200);
        $response->assertSee('Edit Appointment'); // Check for the page title
        $response->assertSee('Update appointment details'); // Check for the subtitle
        $response->assertSee('Appointment Date'); // Check for the date field label
        $response->assertSee('Appointment Time'); // Check for the time field label
        $response->assertSee('Status'); // Check for the status dropdown
        $response->assertSee('Notes'); // Check for the notes textarea
        $response->assertSee('Update Appointment'); // Check for the submit button
    }

    /**
     * Test that the form contains the correct data.
     */
    public function testEditAppointmentFormContainsCorrectData()
    {
        $user = User::factory()->admin()->create(); // Create an admin user
        $this->actingAs($user); // Authenticate the admin user

        $appointment = Appointment::factory()->create([
            'appointment_date' => '2025-05-10',
            'appointment_time' => '14:00:00',
            'status' => 'pending',
            'notes' => 'Test notes',
        ]);

        $response = $this->get(route('admin.appointments.edit', $appointment->id));

        $response->assertStatus(200);
        $response->assertSee('2025-05-10'); // Check for the appointment date
        $response->assertSee('14:00:00'); // Check for the appointment time
        $response->assertSee('pending'); // Check for the status
        $response->assertSee('Test notes'); // Check for the notes
    }
}
