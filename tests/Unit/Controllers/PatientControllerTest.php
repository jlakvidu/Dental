<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\PatientController;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Tests\TestCase;

class PatientControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_patients()
    {
        Patient::factory()->count(10)->create();

        $controller = new PatientController();
        $request = Request::create('/patients', 'GET');

        $response = $controller->index($request);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
        $data = $response->getData();
        $this->assertArrayHasKey('patients', $data);
        $this->assertCount(5, $data['patients']); // Assuming pagination is set to 5 per page
    }

    public function test_update_patient_updates_existing_patient()
    {
        $patient = Patient::factory()->create();

        $request = Request::create('/patients/' . $patient->id, 'PUT', [
            'id' => $patient->id,
            'name' => 'Jane Doe',
            'mobileNumber' => '0987654321',
            'address' => '456 Elm St',
            'age' => 25,
            'gender' => 'female',
            'nic' => '987654321V'
        ]);

        $controller = new PatientController();
        $response = $controller->update($request);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'name' => 'Jane Doe',
            'mobileNumber' => '0987654321',
        ]);
    }

    public function test_destroy_deletes_patient_and_related_invoices()
    {
        $patient = Patient::factory()->create();
        Invoice::factory()->create(['patient_id' => $patient->id]);

        $controller = new PatientController();
        $response = $controller->destroy($patient);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
        $this->assertDatabaseMissing('invoices', ['patient_id' => $patient->id]);
    }

    public function test_get_patient_by_id_returns_correct_data()
    {
        $patient = Patient::factory()->create();

        $controller = new PatientController();
        $response = $controller->getPatientByID($patient->id);

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals($patient->id, $data->data->id);
    }

    public function test_get_total_patients_returns_correct_data()
    {
        Patient::factory()->count(10)->create();

        $controller = new PatientController();
        $response = $controller->getTotalPatients();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(10, $data->total);
    }

    public function test_get_treatment_stats_returns_correct_data()
    {
        InvoiceTreatment::factory()->create(['treatMent' => 'Cleaning']);
        InvoiceTreatment::factory()->create(['treatMent' => 'Whitening']);
        InvoiceTreatment::factory()->create(['treatMent' => 'Cleaning']);

        $controller = new PatientController();
        $response = $controller->getTreatmentStats();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertCount(2, $data);
        $this->assertEquals('Cleaning', $data[0]->treatment);
        $this->assertEquals(2, $data[0]->count);
    }

    public function test_download_pdf_generates_pdf()
    {
        $patient = Patient::factory()->create();

        Pdf::shouldReceive('loadView')
            ->once()
            ->with('admin.Patient.pdf', \Mockery::on(function ($data) use ($patient) {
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

    public function test_get_contact_info_returns_correct_data()
    {
        $patient = Patient::factory()->create();

        $controller = new PatientController();
        $response = $controller->getContactInfo($patient->id);

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals($patient->name, $data->data->name);
        $this->assertEquals($patient->mobileNumber, $data->data->mobileNumber);
    }
}
