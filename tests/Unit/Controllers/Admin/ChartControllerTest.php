<?php

namespace Tests\Unit\Controllers\Admin;

use App\Http\Controllers\Admin\ChartController;
use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChartControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_revenue_returns_correct_data()
    {
        Invoice::factory()->create(['created_at' => '2023-01-01', 'totalAmount' => 1000]);
        Invoice::factory()->create(['created_at' => '2023-01-15', 'totalAmount' => 2000]);
        Invoice::factory()->create(['created_at' => '2023-02-01', 'totalAmount' => 1500]);

        $controller = new ChartController();
        $response = $controller->revenue();

        $this->assertEquals(200, $response->status());
        $data = $response->getData();
        $this->assertCount(2, $data);
        $this->assertEquals('2023-01', $data[0]->month);
        $this->assertEquals(3000, $data[0]->total);
        $this->assertEquals('2023-02', $data[1]->month);
        $this->assertEquals(1500, $data[1]->total);
    }

    public function test_treatments_returns_correct_data()
    {
        InvoiceTreatment::factory()->create(['treatMent' => 'Cleaning']);
        InvoiceTreatment::factory()->create(['treatMent' => 'Cleaning']);
        InvoiceTreatment::factory()->create(['treatMent' => 'Whitening']);

        $controller = new ChartController();
        $response = $controller->treatments();

        $this->assertEquals(200, $response->status());
        $data = $response->getData();
        $this->assertCount(3, $data); // Includes header row
        $this->assertEquals(['Treatment', 'Count'], $data[0]);
        $this->assertEquals(['Cleaning', 2], $data[1]);
        $this->assertEquals(['Whitening', 1], $data[2]);
    }

    public function test_appointments_returns_correct_data()
    {
        Appointment::factory()->create(['status' => 'confirmed']);
        Appointment::factory()->create(['status' => 'confirmed']);
        Appointment::factory()->create(['status' => 'pending']);

        $controller = new ChartController();
        $response = $controller->appointments();

        $this->assertEquals(200, $response->status());
        $data = $response->getData();
        $this->assertCount(3, $data); // Includes header row
        $this->assertEquals(['Status', 'Count'], $data[0]);
        $this->assertEquals(['Confirmed', 2], $data[1]);
        $this->assertEquals(['Pending', 1], $data[2]);
    }
}
