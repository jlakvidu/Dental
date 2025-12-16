<?php

namespace Tests\Unit\Controllers\Admin;

use App\Http\Controllers\Admin\PatientController;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Tests\TestCase;
use Carbon\Carbon;

class PatientControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_patients()
    {
        Patient::factory()->count(10)->create();

        $controller = new PatientController();
        $request = Request::create('/admin/patients', 'GET');

        View::shouldReceive('make')
            ->once()
            ->with('admin.Patient.list', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('patients', $data);
                $this->assertNotEmpty($data['patients']);
                $this->assertEquals(5, $data['patients']->perPage());
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_index_filters_by_keyword()
    {
        Patient::factory()->create(['name' => 'John Doe', 'mobileNumber' => '1234567890']);
        Patient::factory()->create(['name' => 'Jane Smith', 'mobileNumber' => '0987654321']);

        $controller = new PatientController();
        $request = Request::create('/admin/patients?keyword=John', 'GET');

        View::shouldReceive('make')
            ->once()
            ->with('admin.Patient.list', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('patients', $data);
                $this->assertCount(1, $data['patients']);
                $this->assertEquals('John Doe', $data['patients']->first()->name);
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_index_filters_by_recent()
    {
        Patient::factory()->create(['lastVisit' => now()->subDays(1)]);
        Patient::factory()->create(['lastVisit' => now()->subDays(5)]);

        $controller = new PatientController();
        $request = Request::create('/admin/patients?filter=recent', 'GET');

        View::shouldReceive('make')
            ->once()
            ->with('admin.Patient.list', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('patients', $data);
                $this->assertEquals(
                    now()->subDays(1)->toDateString(),
                    Carbon::parse($data['patients']->first()->lastVisit)->toDateString()
                );
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_index_filters_by_pending_balance()
    {
        Patient::factory()->create(['balance' => 100]);
        Patient::factory()->create(['balance' => 0]);

        $controller = new PatientController();
        $request = Request::create('/admin/patients?filter=pending', 'GET');

        View::shouldReceive('make')
            ->once()
            ->with('admin.Patient.list', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('patients', $data);
                $this->assertCount(1, $data['patients']);
                $this->assertEquals(100, $data['patients']->first()->balance);
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_download_pdf_generates_pdf()
    {
        $patient = Patient::factory()->create();

        Pdf::shouldReceive('loadView')
            ->once()
            ->with('admin.Patient.pdf', \Mockery::on(function ($data) use ($patient) {
                $this->assertArrayHasKey('patient', $data);
                $this->assertEquals($patient->id, $data['patient']->id);
                return true;
            }))
            ->andReturnSelf();

        Pdf::shouldReceive('download')
            ->once()
            ->with('patient-' . $patient->id . '.pdf')
            ->andReturn(response('PDF content', 200, ['Content-Type' => 'application/pdf']));

        $controller = new PatientController();
        $response = $controller->downloadPDF($patient);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }
}
