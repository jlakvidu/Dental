<?php

namespace Tests\Feature\User\Invoices;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use App\Models\Patient;
use App\Models\User;

class UserInvoicePdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the invoice PDF view renders correctly.
     */
    public function testInvoicePdfViewRendersCorrectly()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create a patient and an invoice with treatments
        $patient = Patient::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
            'totalAmount' => 5000,
            'advanceAmount' => 3000,
        ]);
        InvoiceTreatment::factory()->create([
            'invoice_id' => $invoice->id,
            'treatMent' => 'Teeth Cleaning',
        ]);

        // Render the view
        $view = view('user.invoices.pdf', ['invoice' => $invoice->load('invoiceTreatment', 'patient')])->render();

        // Assert the view contains expected content
        $this->assertStringContainsString('Invoice', $view);
        $this->assertStringContainsString('INV-' . str_pad($invoice->id, 5, '0', STR_PAD_LEFT), $view);
        $this->assertStringContainsString('Teeth Cleaning', $view);
        $this->assertStringContainsString('Total Amount: Rs. 5,000.00', $view);
        $this->assertStringContainsString('Amount Paid: Rs. 3,000.00', $view);
        $this->assertStringContainsString('Balance Due: Rs. 2,000.00', $view);
    }

    /**
     * Test that the invoice PDF displays the correct payment status.
     */
    public function testInvoicePdfDisplaysCorrectPaymentStatus()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create a patient and an invoice with full payment
        $patient = Patient::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
            'totalAmount' => 5000,
            'advanceAmount' => 5000,
        ]);

        // Render the view
        $view = view('user.invoices.pdf', ['invoice' => $invoice->load('patient')])->render();

        // Assert the view contains the "Paid in Full" status
        $this->assertStringContainsString('Paid in Full', $view);

        // Create an invoice with pending payment
        $invoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
            'totalAmount' => 5000,
            'advanceAmount' => 3000,
        ]);

        // Render the view
        $view = view('user.invoices.pdf', ['invoice' => $invoice->load('patient')])->render();

        // Assert the view contains the "Payment Pending" status
        $this->assertStringContainsString('Payment Pending', $view);
    }

    /**
     * Test that the invoice PDF includes all treatment details.
     */
    public function testInvoicePdfIncludesAllTreatmentDetails()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create a patient and an invoice with multiple treatments
        $patient = Patient::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
            'totalAmount' => 8000,
            'advanceAmount' => 4000,
        ]);
        InvoiceTreatment::factory()->create([
            'invoice_id' => $invoice->id,
            'treatMent' => 'Teeth Cleaning',
        ]);
        InvoiceTreatment::factory()->create([
            'invoice_id' => $invoice->id,
            'treatMent' => 'Cavity Filling',
        ]);

        // Render the view
        $view = view('user.invoices.pdf', ['invoice' => $invoice->load('invoiceTreatment', 'patient')])->render();

        // Assert the view contains all treatment details
        $this->assertStringContainsString('Teeth Cleaning', $view);
        $this->assertStringContainsString('Cavity Filling', $view);
    }
}
