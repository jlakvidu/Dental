<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexInvoiceControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the invoice index page renders successfully.
     */
    public function testInvoiceIndexPageRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create mock invoices
        $patient = Patient::factory()->create();
        Invoice::factory()->count(5)->create(['patient_id' => $patient->id]);

        // Send a GET request to the invoice index route
        $response = $this->get(route('admin.invoice.index'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific invoice details
        $response->assertSee('Invoice List');
        $response->assertSee($patient->name);
    }

    /**
     * Test that the invoice view page renders successfully.
     */
    public function testInvoiceViewPageRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock invoice
        $patient = Patient::factory()->create();
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);

        // Send a GET request to the invoice view route
        $response = $this->get(route('admin.invoice.view', $invoice->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific invoice details
        $response->assertSee("#{$invoice->id}");
        $response->assertSee($patient->name);
    }

    /**
     * Test that the invoice update functionality works correctly.
     */
    public function testInvoiceUpdateWorksCorrectly()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock invoice
        $patient = Patient::factory()->create();
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);

        // Send a PUT request to update the invoice
        $response = $this->put(route('admin.invoice.update', $invoice->id), [
            'totalAmount' => 5000,
            'advanceAmount' => 2000,
            'visitDate' => now()->addDays(7)->toDateString(),
            'otherNote' => 'Updated note',
        ]);


        // Assert the invoice was updated in the database
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'totalAmount' => 5000,
            'advanceAmount' => 2000,
            'visitDate' => now()->addDays(7)->startOfDay()->toDateTimeString(), // Match the full datetime format
            'otherNote' => 'Updated note',
        ]);
    }

    /**
     * Test that the invoice download functionality works correctly.
     */
    public function testInvoiceDownloadWorksCorrectly()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock invoice
        $patient = Patient::factory()->create();
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);

        // Send a GET request to download the invoice
        $response = $this->get(route('admin.invoice.download', $invoice->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the response contains a PDF file
        $response->assertHeader('Content-Type', 'application/pdf');
    }
}
