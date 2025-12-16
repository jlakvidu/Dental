<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExportPdfViewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the export PDF view renders correctly.
     */
    public function testExportPdfViewRendersSuccessfully()
    {
        // Create mock data
        $patients = 100;
        $appointments = collect([
            (object) ['status' => 'confirmed', 'total' => 50],
            (object) ['status' => 'pending', 'total' => 30],
            (object) ['status' => 'cancelled', 'total' => 20],
        ]);
        $revenue = (object) ['total' => 5000, 'advance' => 1500];
        $invoices = Invoice::factory(3)->create();

        // Render the view
        $view = $this->view('admin.Charts.export-pdf', compact('appointments', 'revenue', 'patients', 'invoices'));

        // Assert the view contains specific data
        $view->assertSee('Dental Management Analytics Report');
        $view->assertSee('Appointments Summary');
        $view->assertSee('Total Appointments: 100');
        $view->assertSee('Confirmed: 50');
        $view->assertSee('Pending: 30');
        $view->assertSee('Cancelled: 20');
        $view->assertSee('Financial Summary');
        $view->assertSee('Total Revenue: $5,000.00');
        $view->assertSee('Total Advance: $1,500.00');
        $view->assertSee('Patient Statistics');
        $view->assertSee('Total Patients: 100');
        $view->assertSee('Recent Invoices');

        // Assert the invoices are displayed
        foreach ($invoices as $invoice) {
            $view->assertSee("#{$invoice->id}");
            $view->assertSee($invoice->patient->name);
            $view->assertSee($invoice->created_at->format('M d, Y'));
            $view->assertSee(number_format($invoice->totalAmount, 2));
            $view->assertSee(ucfirst($invoice->status));
        }
    }
}
