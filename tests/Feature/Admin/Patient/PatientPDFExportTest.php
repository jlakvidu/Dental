<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PatientPDFExportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the patient PDF export route works successfully.
     */
    public function testPatientPDFExportWorksSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient with invoices and treatments
        $patient = Patient::factory()->create();
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);
        InvoiceTreatment::factory()->count(3)->create(['invoice_id' => $invoice->id]);

        // Send a GET request to the patient PDF export route
        $response = $this->get(route('admin.patient.download', $patient->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the response contains a PDF file
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    /**
     * Test that the patient PDF export fails for non-existent patients.
     */
    public function testPatientPDFExportFailsForNonExistentPatient()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Send a GET request to the patient PDF export route with a non-existent patient ID
        $response = $this->get(route('admin.patient.download', 999));

        // Assert the response status is 404
        $response->assertStatus(404);
    }

    /**
     * Test that unauthorized users cannot access the patient PDF export route.
     */
    public function testUnauthorizedUserCannotAccessPatientPDFExport()
    {
        // Create a regular user and authenticate
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Send a GET request to the patient PDF export route
        $response = $this->get(route('admin.patient.download', $patient->id));

        // Assert the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }
}
