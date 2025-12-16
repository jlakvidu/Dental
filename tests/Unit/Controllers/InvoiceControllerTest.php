<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\InvoiceController;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\TreatmentSubCategoriesOne;
use App\Models\TreatmentSubCategoriesTwo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Tests\TestCase;

class InvoiceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_invoices()
    {
        Patient::factory()->count(5)->create();
        Invoice::factory()->count(10)->create();

        $controller = new InvoiceController();
        $request = Request::create('/invoices', 'GET');

        $response = $controller->index($request);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
        $data = $response->getData();
        $this->assertArrayHasKey('invoices', $data);
        $this->assertCount(5, $data['invoices']); // Assuming pagination is set to 5 per page
    }

    public function test_create_returns_patient_data()
    {
        $patient = Patient::factory()->create();

        $controller = new InvoiceController();
        $response = $controller->create($patient->id);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
        $data = $response->getData();
        $this->assertEquals($patient->id, $data['patient']->id);
    }

    public function test_store_creates_invoice_and_treatments()
    {
        $patient = Patient::factory()->create();

        $request = Request::create('/invoices', 'POST', [
            'patient_id' => $patient->id,
            'totalAmount' => 1000,
            'advanceAmount' => 500,
            'visitDate' => now()->toDateString(),
            'otherNote' => 'Test note',
            'treatments' => [
                [
                    'treatment' => 'Cleaning',
                    'subtype' => 'Subtype 1',
                    'position' => 'Position 1'
                ],
                [
                    'treatment' => 'Whitening',
                    'subtype' => 'Subtype 2',
                    'position' => 'Position 2'
                ]
            ]
        ]);

        $controller = new InvoiceController();
        $response = $controller->store($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertDatabaseHas('invoices', [
            'patient_id' => $patient->id,
            'totalAmount' => 1000,
            'advanceAmount' => 500,
        ]);
        $this->assertDatabaseHas('invoice_treatments', [
            'treatMent' => 'Cleaning',
        ]);
        $this->assertDatabaseHas('invoice_treatments', [
            'treatMent' => 'Whitening',
        ]);
    }

    public function test_update_updates_invoice_and_treatments()
    {
        $invoice = Invoice::factory()->create();
        InvoiceTreatment::factory()->create(['invoice_id' => $invoice->id]);

        $request = Request::create('/invoices/' . $invoice->id, 'PUT', [
            'totalAmount' => 1500,
            'advanceAmount' => 700,
            'visitDate' => now()->toDateString(),
            'otherNote' => 'Updated note',
            'treatments' => [
                [
                    'treatment' => 'Filling',
                    'subtype_id' => null,
                    'position_id' => null
                ]
            ]
        ]);

        $controller = new InvoiceController();
        $response = $controller->update($request, $invoice->id);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'totalAmount' => 1500,
            'advanceAmount' => 700,
        ]);
        $this->assertDatabaseHas('invoice_treatments', [
            'treatMent' => 'Filling',
        ]);
    }

    public function test_view_returns_invoice_data()
    {
        $invoice = Invoice::factory()->create();
        InvoiceTreatment::factory()->create(['invoice_id' => $invoice->id]);

        $controller = new InvoiceController();
        $response = $controller->view($invoice->id);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
        $data = $response->getData();
        $this->assertEquals($invoice->id, $data['invoice']->id);
    }

    public function test_download_pdf_generates_pdf()
    {
        $invoice = Invoice::factory()->create();
        InvoiceTreatment::factory()->create(['invoice_id' => $invoice->id]);

        Pdf::shouldReceive('loadView')
            ->once()
            ->with('admin.invoice.pdf', \Mockery::on(function ($data) use ($invoice) {
                $this->assertEquals($invoice->id, $data['invoice']->id);
                return true;
            }))
            ->andReturnSelf();

        Pdf::shouldReceive('download')
            ->once()
            ->with('invoice-' . $invoice->id . '.pdf')
            ->andReturn(response('PDF content', 200, ['Content-Type' => 'application/pdf']));

        $controller = new InvoiceController();
        $response = $controller->downloadPDF($invoice->id);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_get_recent_invoices_returns_correct_data()
    {
        Invoice::factory()->count(5)->create();

        $controller = new InvoiceController();
        $response = $controller->getRecentInvoices();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertCount(5, $data);
    }

    public function test_get_monthly_revenue_returns_correct_data()
    {
        Invoice::factory()->create(['created_at' => now(), 'totalAmount' => 1000]);
        Invoice::factory()->create(['created_at' => now()->subMonth(), 'totalAmount' => 500]);

        $controller = new InvoiceController();
        $response = $controller->getMonthlyRevenue();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(1000, $data->amount); // Use -> to access stdClass properties
        $this->assertEquals(100, $data->percentageChange);
    }

    public function test_get_pending_payments_returns_correct_data()
    {
        Invoice::factory()->create(['totalAmount' => 1000, 'advanceAmount' => 500]);
        Invoice::factory()->create(['totalAmount' => 800, 'advanceAmount' => 300]);

        $controller = new InvoiceController();
        $response = $controller->getPendingPayments();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(1000, $data->amount); // Use -> to access stdClass properties
    }
}
