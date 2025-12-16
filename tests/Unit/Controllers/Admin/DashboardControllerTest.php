<?php

namespace Tests\Unit\Controllers\Admin;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_total_patients()
    {
        Patient::factory()->count(10)->create();
        Patient::factory()->count(5)->create(['created_at' => Carbon::now()->subMonth()]);

        $controller = new DashboardController();
        $response = $controller->getTotalPatients();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(15, $data->total);
        $this->assertIsNumeric($data->percentageChange);
    }

    public function test_get_today_appointments()
    {
        Appointment::factory()->count(5)->create(['appointment_date' => Carbon::today()]);
        Appointment::factory()->count(3)->create(['appointment_date' => Carbon::yesterday()]);

        $controller = new DashboardController();
        $response = $controller->getTodayAppointments();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(5, $data->count);
        $this->assertIsNumeric($data->percentageChange);
    }

    public function test_get_monthly_revenue()
    {
        Invoice::factory()->create(['created_at' => Carbon::now(), 'totalAmount' => 1000]);
        Invoice::factory()->create(['created_at' => Carbon::now(), 'totalAmount' => 2000]);
        Invoice::factory()->create(['created_at' => Carbon::now()->subMonth(), 'totalAmount' => 1500]);

        $controller = new DashboardController();
        $response = $controller->getMonthlyRevenue();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(3000, $data->amount);
        $this->assertIsNumeric($data->percentageChange);
    }

    public function test_get_pending_payments()
    {
        Invoice::factory()->create(['totalAmount' => 5000, 'advanceAmount' => 2000]);
        Invoice::factory()->create(['totalAmount' => 3000, 'advanceAmount' => 1000, 'created_at' => Carbon::today()]);
        Invoice::factory()->create(['totalAmount' => 4000, 'advanceAmount' => 4000, 'created_at' => Carbon::yesterday()]);

        $controller = new DashboardController();
        $response = $controller->getPendingPayments();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(5000, $data->amount); // 5000 = (5000-2000) + (3000-1000)
        $this->assertIsNumeric($data->percentageChange);
    }
}
