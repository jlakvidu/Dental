<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PatientShowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the patient details page renders successfully.
     */
    public function testPatientDetailsPageRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Send a GET request to the patient details route
        $response = $this->get(route('admin.patient.show', $patient->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific patient details
        $response->assertSee($patient->name);
        $response->assertSee($patient->address);
        $response->assertSee($patient->mobileNumber);
    }

    /**
     * Test that the treatment and invoice history is displayed correctly.
     */
    public function testTreatmentAndInvoiceHistoryIsDisplayedCorrectly()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient with invoices and treatments
        $patient = Patient::factory()->create();
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);
        InvoiceTreatment::factory()->count(3)->create(['invoice_id' => $invoice->id]);

        // Send a GET request to the patient details route
        $response = $this->get(route('admin.patient.show', $patient->id));

        // Assert the view contains invoice and treatment details
        $response->assertSee($invoice->id);
        foreach ($invoice->invoiceTreatment as $treatment) {
            $response->assertSee($treatment->treatMent);
        }
    }

    /**
     * Test that the delete confirmation modal is present.
     */
    public function testDeleteConfirmationModalIsPresent()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Send a GET request to the patient details route
        $response = $this->get(route('admin.patient.show', $patient->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the delete confirmation modal is present
        $response->assertSee('Confirm Delete');
        $response->assertSee('Are you sure you want to delete this patient?');
    }

    /**
     * Test that unauthorized users cannot access the patient details page.
     */
    public function testUnauthorizedUserCannotAccessPatientDetailsPage()
    {
        // Create a regular user and authenticate
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Send a GET request to the patient details route
        $response = $this->get(route('admin.patient.show', $patient->id));

        // Assert the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }
}
