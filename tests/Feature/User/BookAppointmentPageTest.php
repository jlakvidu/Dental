<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Patient;
use App\Models\Appointment;

class BookAppointmentPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the book appointment page renders successfully.
     */
    public function testBookAppointmentPageRendersSuccessfully()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a GET request to the book appointment page
        $response = $this->get(route('user.book.appointment'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the page contains the booking form
        $response->assertSee('Book Your Appointment');
        $response->assertSee('Preferred Date');
        $response->assertSee('Additional Notes');
        $response->assertSee('Request Appointment');
    }

    /**
     * Test that validation errors are displayed for invalid form submissions.
     */
    public function testValidationErrorsAreDisplayedForInvalidFormSubmissions()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send a POST request with invalid data
        $response = $this->post(route('user.store.appointment'), [
            'appointment_date' => '', // Missing date
            'notes' => str_repeat('A', 1001), // Exceeding max length
        ]);

        // Assert the response redirects back with errors
        $response->assertSessionHasErrors(['appointment_date', 'notes']);
    }

    /**
     * Test that unauthenticated users cannot access the book appointment page.
     */
    public function testUnauthenticatedUsersCannotAccessBookAppointmentPage()
    {
        // Send a GET request to the book appointment page without authentication
        $response = $this->get(route('user.book.appointment'));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that unauthenticated users cannot submit the appointment booking form.
     */
    public function testUnauthenticatedUsersCannotSubmitAppointmentBookingForm()
    {
        // Send a POST request to book an appointment without authentication
        $response = $this->post(route('user.store.appointment'), [
            'appointment_date' => now()->addDays(3)->format('Y-m-d'),
            'notes' => 'Routine check-up',
        ]);

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));

        // Assert the appointment is not stored in the database
        $this->assertDatabaseMissing('appointments', [
            'appointment_date' => now()->addDays(3)->format('Y-m-d'),
            'notes' => 'Routine check-up',
        ]);
    }
}
