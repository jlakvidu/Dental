<?php

namespace Tests\Unit\Controllers\Admin;

use App\Http\Controllers\Admin\InvoiceController;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Tests\TestCase;

class InvoiceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_invoices()
    {
        Patient::factory()->create();
        Invoice::factory()->count(10)->create();

        $controller = new InvoiceController();
        $request = Request::create('/admin/invoices', 'GET');

        // Mock the view to capture the data passed to it
        View::shouldReceive('make')
            ->once()
            ->with('admin.invoice.index', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('invoices', $data);
                $this->assertNotEmpty($data['invoices']);
                $this->assertEquals(5, $data['invoices']->perPage());
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_index_filters_by_keyword()
    {
        $patient = Patient::factory()->create(['name' => 'John Doe']);
        Invoice::factory()->create(['patient_id' => $patient->id]);

        $controller = new InvoiceController();
        $request = Request::create('/admin/invoices?keyword=John', 'GET');

        // Mock the view to capture the data passed to it
        View::shouldReceive('make')
            ->once()
            ->with('admin.invoice.index', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('invoices', $data);
                $this->assertCount(1, $data['invoices']);
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_index_filters_by_paid_status()
    {
        Invoice::factory()->create(['totalAmount' => 1000, 'advanceAmount' => 1000]);
        Invoice::factory()->create(['totalAmount' => 2000, 'advanceAmount' => 1500]);

        $controller = new InvoiceController();
        $request = Request::create('/admin/invoices?filter=paid', 'GET');

        // Mock the view to capture the data passed to it
        View::shouldReceive('make')
            ->once()
            ->with('admin.invoice.index', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('invoices', $data);
                $this->assertCount(1, $data['invoices']);
                $this->assertEquals(1000, $data['invoices']->first()->totalAmount);
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_download_generates_pdf()
    {
        $patient = Patient::factory()->create();
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);

        // Mock the PDF facade
        Pdf::shouldReceive('loadView')
            ->once()
            ->with('admin.invoice.pdf', \Mockery::on(function ($data) use ($invoice) {
                $this->assertArrayHasKey('invoice', $data);
                $this->assertEquals($invoice->id, $data['invoice']->id);
                return true;
            }))
            ->andReturnSelf();

        Pdf::shouldReceive('download')
            ->once()
            ->with('invoice-' . $invoice->id . '.pdf')
            ->andReturn(response('PDF content', 200, ['Content-Type' => 'application/pdf']));

        $controller = new InvoiceController();
        $response = $controller->download($invoice->id);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }
}
