<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\User;
use App\Models\InvoiceTreatment;
use App\Models\TreatmentSubCategoriesOne;
use App\Models\TreatmentSubCategoriesTwo;

class InvoiceViewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that unauthenticated users cannot access the invoice details page.
     */
    public function testUnauthenticatedUsersCannotAccessInvoiceDetailsPage()
    {
        // Create an invoice
        $invoice = Invoice::factory()->create();

        // Send a GET request to the invoice details page without authentication
        $response = $this->get(route('user.invoices.view', $invoice->id));

        // Assert the user is redirected to the login page
        $response->assertRedirect(route('login'));
    }
}
