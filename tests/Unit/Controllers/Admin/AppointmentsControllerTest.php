<?php

namespace Tests\Unit\Controllers\Admin;

use App\Http\Controllers\Admin\AppointmentsController;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class AppointmentsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_appointments()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Appointment::factory()->count(10)->create();

        $controller = new AppointmentsController();
        $request = Request::create('/admin/appointments', 'GET');

        // Mock the view to capture the data passed to it
        View::shouldReceive('make')
            ->once()
            ->with('admin.Appointments.index', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('appointments', $data);
                $this->assertNotEmpty($data['appointments']);
                $this->assertEquals(5, $data['appointments']->perPage());
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_index_filters_by_status()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Appointment::factory()->create(['status' => 'confirmed']);
        Appointment::factory()->create(['status' => 'pending']);

        $controller = new AppointmentsController();
        $request = Request::create('/admin/appointments?status=confirmed', 'GET');

        // Mock the view to capture the data passed to it
        View::shouldReceive('make')
            ->once()
            ->with('admin.Appointments.index', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('appointments', $data);
                $appointments = $data['appointments'];
                $this->assertCount(1, $appointments);
                $this->assertEquals('confirmed', $appointments->first()->status);
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }

    public function test_index_filters_by_date()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $date = now()->toDateString();
        Appointment::factory()->create(['appointment_date' => $date]);
        Appointment::factory()->create(['appointment_date' => now()->addDay()->toDateString()]);

        $controller = new AppointmentsController();
        $request = Request::create("/admin/appointments?date={$date}", 'GET');

        // Mock the view to capture the data passed to it
        View::shouldReceive('make')
            ->once()
            ->with('admin.Appointments.index', \Mockery::on(function ($data) use ($date) {
                $this->assertArrayHasKey('appointments', $data);
                $appointments = $data['appointments'];
                $this->assertCount(1, $appointments);
                $this->assertEquals($date, $appointments->first()->appointment_date->toDateString());
                return true;
            }), [])
            ->andReturnSelf();

        $controller->index($request);
    }
}
