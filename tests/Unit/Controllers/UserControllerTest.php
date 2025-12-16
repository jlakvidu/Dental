<?php

namespace Tests\Unit\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_user_dashboard()
    {
        $user = User::factory()->create();
        $patient = Patient::factory()->create(['mobileNumber' => $user->mobile_number]);

        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'visitDate' => now()->addDays(1),
        ]);
        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'visitDate' => now()->subDays(1),
        ]);

        $this->actingAs($user);

        $response = $this->get(route('user.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('user.user_dashboard');
    }

    public function test_book_appointment_displays_form()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('user.book.appointment'));

        $response->assertStatus(200);
        $response->assertViewIs('user.book_appointment');
        $response->assertViewHas('user', $user);
        $response->assertViewHas('treatments');
    }


    public function test_appointments_displays_user_appointments()
    {
        $user = User::factory()->create();
        Appointment::factory()->count(3)->create(['user_id' => $user->id]);

        $this->actingAs($user);

        $response = $this->get(route('user.appointments'));

        $response->assertStatus(200);
        $response->assertViewIs('user.appointments');
        $response->assertViewHas('appointments');
    }

    public function test_appointment_details_displays_correct_appointment()
    {
        $user = User::factory()->create();
        $patient = Patient::factory()->create(['mobileNumber' => $user->mobile_number]);
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($user);

        $response = $this->get(route('user.appointment.details', $invoice->id));

        $response->assertStatus(200);
        $response->assertViewIs('user.appointment_details');
        $response->assertViewHas('appointment', $invoice);
    }

    public function test_cancel_appointment_marks_appointment_as_cancelled()
    {
        $user = User::factory()->create();
        $patient = Patient::factory()->create(['mobileNumber' => $user->mobile_number]);
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id, 'visitDate' => now()->addDays(1), 'otherNote' => 'Ex eum est aut tenetur enim.']);

        $this->actingAs($user);

        $response = $this->post(route('user.appointment.cancel', $invoice->id));

        $response->assertRedirect(route('user.appointments'));
        $response->assertSessionHas('success', 'Appointment cancelled successfully.');

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
        ]);

        $updatedInvoice = Invoice::find($invoice->id);
        $this->assertStringContainsString('Cancelled by user on ' . now()->format('Y-m-d H:i'), $updatedInvoice->otherNote);
    }

    public function test_profile_displays_user_profile()
    {
        $user = User::factory()->create();
        $patient = Patient::factory()->create(['mobileNumber' => $user->mobile_number]);

        $this->actingAs($user);

        $response = $this->get(route('user.profile'));

        $response->assertStatus(200);
        $response->assertViewIs('user.profile');
        $response->assertViewHas('user', $user);
        $response->assertViewHas('patient', $patient);
    }

    public function test_get_terms_status_returns_correct_data()
    {
        $user = User::factory()->create(['terms_agreed' => true]);

        $this->actingAs($user);

        $response = $this->get(route('user.api.terms.status'));

        $response->assertStatus(200);
        $response->assertJson([
            'terms_agreed' => true,
        ]);
    }

    public function test_clear_login_session_clears_session()
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        session(['first_login' => true]);

        $response = $this->get(route('user.clear.login.session'));

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertNull(session('first_login'));
    }
}
