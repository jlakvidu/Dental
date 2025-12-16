<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\AppointmentController;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class AppointmentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_appointments()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Appointment::factory()->count(10)->create();

        $controller = new AppointmentController();
        $request = Request::create('/appointments', 'GET');

        $response = $controller->index($request);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
        $data = $response->getData();
        $this->assertArrayHasKey('appointments', $data);
        $this->assertCount(5, $data['appointments']); // Assuming pagination is set to 5 per page
    }

    public function test_get_today_appointments_returns_correct_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $patient = Patient::factory()->create();
        Appointment::factory()->create(['appointment_date' => Carbon::today(), 'patient_id' => $patient->id]);

        $controller = new AppointmentController();
        $response = $controller->getTodayAppointments();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertTrue($data->success);
        $this->assertCount(1, $data->appointments);
    }

    public function test_store_creates_appointment()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $patient = Patient::factory()->create();

        $request = Request::create('/appointments', 'POST', [
            'patient_id' => $patient->id,
            'appointment_date' => Carbon::tomorrow()->toDateString(),
            'appointment_time' => '10:00:00',
            'notes' => 'Test appointment',
        ]);

        $controller = new AppointmentController();
        $response = $controller->store($request);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'appointment_date' => Carbon::tomorrow()->startOfDay()->toDateTimeString(), // Match full datetime
            'appointment_time' => '10:00:00',
            'notes' => 'Test appointment',
        ]);
    }

    public function test_update_updates_appointment()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $appointment = Appointment::factory()->create();

        $request = Request::create('/appointments/' . $appointment->id, 'PUT', [
            'appointment_date' => Carbon::tomorrow()->toDateString(),
            'appointment_time' => '11:00:00',
            'status' => 'confirmed',
            'notes' => 'Updated appointment',
        ]);

        $controller = new AppointmentController();
        $response = $controller->update($request, $appointment->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'appointment_date' => Carbon::tomorrow()->startOfDay()->toDateTimeString(), // Match full datetime
            'appointment_time' => '11:00:00',
            'status' => 'confirmed',
            'notes' => 'Updated appointment',
        ]);
    }

    public function test_confirm_confirms_appointment()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $appointment = Appointment::factory()->create(['status' => 'pending']);

        $controller = new AppointmentController();
        $response = $controller->confirm($appointment->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_cancel_cancels_appointment()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $appointment = Appointment::factory()->create(['status' => 'confirmed']);

        $controller = new AppointmentController();
        $response = $controller->cancel($appointment->id);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_get_stats_returns_correct_data()
    {
        Appointment::factory()->create(['status' => 'pending']);
        Appointment::factory()->create(['status' => 'confirmed']);
        Appointment::factory()->create(['status' => 'cancelled']);

        $controller = new AppointmentController();
        $response = $controller->getStats();

        $this->assertEquals(200, $response->getStatusCode());
        $data = $response->getData();
        $this->assertEquals(1, $data->pending); // Access properties with -> instead of array syntax
        $this->assertEquals(1, $data->confirmed);
        $this->assertEquals(1, $data->cancelled);
    }
}
