<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExportAnalyticsReportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the export analytics report view renders correctly.
     */
    public function testExportAnalyticsReportViewRendersSuccessfully()
    {
        // Create mock data
        $totalAppointments = 120;
        $totalPatients = 50;
        $totalAmount = 50000.75;
        $exportDate = now()->format('F d, Y');

        $recentInvoices = Invoice::factory(3)->create();

        // Render the view
        $view = $this->view('admin.Charts.export', compact(
            'totalAppointments',
            'totalPatients',
            'totalAmount',
            'exportDate',
            'recentInvoices'
        ));

        // Assert the view contains specific data
        $view->assertSee('Analytics Report');
        $view->assertSee('Summary Statistics');
        $view->assertSee('Total Appointments');
        $view->assertSee(number_format($totalAppointments));
        $view->assertSee('Total Patients');
        $view->assertSee(number_format($totalPatients));
        $view->assertSee('Total Revenue');
        $view->assertSee('Rs.' . number_format($totalAmount, 2));
        $view->assertSee('Recent Invoices');

        // Assert the invoices are displayed
        foreach ($recentInvoices as $invoice) {
            $view->assertSee("#{$invoice->id}");
            $view->assertSee($invoice->patient->name);
            $view->assertSee($invoice->created_at->format('M d, Y'));
            $view->assertSee('Rs.' . number_format($invoice->totalAmount, 2));
            $view->assertSee(ucfirst($invoice->status));
        }
    }
}
