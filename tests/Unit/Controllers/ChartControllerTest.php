<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\ChartController;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class ChartControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_daily_data_returns_correct_json()
    {
        Invoice::factory()->create(['created_at' => Carbon::today(), 'totalAmount' => 1000, 'advanceAmount' => 500]);
        Appointment::factory()->create(['appointment_date' => Carbon::today()]);

        $controller = new ChartController();
        $response = $controller->getData(new Request(['period' => 'daily']));

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertCount(15, $data); // 14 days + header row
        $this->assertEquals('Total Amount', $data[0][1]);
    }


    public function test_treatments_returns_correct_json()
    {
        InvoiceTreatment::factory()->create(['treatMent' => 'Cleaning']);
        InvoiceTreatment::factory()->create(['treatMent' => 'Whitening']);
        InvoiceTreatment::factory()->create(['treatMent' => 'Cleaning']);

        $controller = new ChartController();
        $response = $controller->treatments(new Request());

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertCount(3, $data); // Header row + 2 treatments
        $this->assertEquals('Cleaning', $data[1][0]);
        $this->assertEquals(2, $data[1][1]);
    }


}
