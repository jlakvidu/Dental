<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Smalot\PdfParser\Parser;

class InvoicePdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the invoice PDF is generated successfully.
     */
    public function testInvoicePdfGeneration()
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
            'visitDate' => now()->addDays(7)->toDateString(),
            'otherNote' => 'This is a test note.',
        ]);

        // Create mock treatments for the invoice
        InvoiceTreatment::factory()->count(3)->create([
            'invoice_id' => $invoice->id,
            'treatMent' => 'Test Treatment',
        ]);

        // Send a GET request to download the invoice PDF
        $response = $this->get(route('admin.invoice.download', $invoice->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the response contains a PDF file
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    /**
     * Test that the invoice PDF contains the correct data.
     */
    public function testInvoicePdfContainsCorrectData()
{
    // Create an admin user and authenticate
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    // Create a mock patient
    $patient = Patient::factory()->create([
        'name' => 'John Doe',
        'age' => 30,
        'gender' => 'Male',
        'address' => '123 Main Street',
        'mobileNumber' => '1234567890',
        'nic' => '123456789V',
    ]);

    // Create a mock invoice
    $invoice = Invoice::factory()->create([
        'patient_id' => $patient->id,
        'totalAmount' => 5000,
        'advanceAmount' => 2000,
        'visitDate' => now()->addDays(7)->toDateString(),
        'otherNote' => 'This is a test note.',
    ]);

    // Create mock treatments for the invoice
    InvoiceTreatment::factory()->count(2)->create([
        'invoice_id' => $invoice->id,
        'treatMent' => 'Test Treatment',
    ]);

    // Send a GET request to download the invoice PDF
    $response = $this->get(route('admin.invoice.download', $invoice->id));

    // Assert the response status is 200
    $response->assertStatus(200);

    // Save PDF content temporarily
    $tempPath = storage_path('app/temp_invoice.pdf');
    file_put_contents($tempPath, $response->getContent());

    // Use PDF parser to extract text
    $parser = new Parser();
    $pdf = $parser->parseFile($tempPath);
    $text = $pdf->getText();

    // Cleanup temp file
    unlink($tempPath);

    // Assert expected content exists in the extracted text
    $this->assertStringContainsString('#' . str_pad($invoice->id, 5, '0', STR_PAD_LEFT), $text);
    $this->assertStringContainsString($patient->name, $text);
    $this->assertStringContainsString('Rs 5,000.00', $text);
    $this->assertStringContainsString('Rs 2,000.00', $text);
    $this->assertStringContainsString('Rs 3,000.00', $text);
}
}
