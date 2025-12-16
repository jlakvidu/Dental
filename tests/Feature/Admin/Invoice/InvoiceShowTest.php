<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InvoiceShowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the invoice details page renders successfully.
     */
    public function testInvoiceDetailsPageRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Create a mock invoice
        $invoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
            'totalAmount' => 5000,
            'advanceAmount' => 2000,
        ]);

        // Create mock treatments for the invoice
        InvoiceTreatment::factory()->count(3)->create([
            'invoice_id' => $invoice->id,
            'treatMent' => 'Test Treatment',
        ]);

        // Send a GET request to the invoice details route
        $response = $this->get(route('admin.invoice.view', $invoice->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific invoice details
        $response->assertSee("Invoice Details");
        $response->assertSee($patient->name);
        $response->assertSee('Rs 5,000.00'); // Total Amount
        $response->assertSee('Rs 2,000.00'); // Advance Amount
        $response->assertSee('Rs 3,000.00'); // Balance Due
    }

    /**
     * Test that the invoice details page contains treatment details.
     */
    public function testInvoiceDetailsPageContainsTreatmentDetails()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Create a mock invoice
        $invoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
        ]);

        // Create mock treatments for the invoice
        $treatments = InvoiceTreatment::factory()->count(2)->create([
            'invoice_id' => $invoice->id,
            'treatMent' => 'Test Treatment',
        ]);

        // Send a GET request to the invoice details route
        $response = $this->get(route('admin.invoice.view', $invoice->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains treatment details
        foreach ($treatments as $treatment) {
            $response->assertSee($treatment->treatMent);
        }
    }

    /**
     * Test that the invoice details page handles a non-existent invoice gracefully.
     */
    public function testInvoiceDetailsPageHandlesNonExistentInvoice()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Send a GET request to a non-existent invoice
        $response = $this->get(route('admin.invoice.view', 999));

        // Assert the response redirects to the invoice index page
        $response->assertRedirect(route('admin.invoice.index'));

        // Assert the session contains an error message
        $response->assertSessionHas('error', 'Invoice not found.');
    }
}
