<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\AdminController;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_redirects_non_admin_users()
    {
        $user = User::factory()->create(['role' => 'user']);
        Auth::shouldReceive('user')->andReturn($user);

        $controller = new AdminController();
        $response = $controller->dashboard();

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('Unauthorized access.', session('error'));
    }

    public function test_dashboard_renders_for_admin_users()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Auth::shouldReceive('user')->andReturn($user);

        DB::shouldReceive('table')
            ->with('activity_logs')
            ->andReturnSelf()
            ->shouldReceive('latest')
            ->andReturnSelf()
            ->shouldReceive('take')
            ->with(5)
            ->andReturnSelf()
            ->shouldReceive('get')
            ->andReturn(collect());

        View::shouldReceive('make')
            ->once()
            ->with('admin.admin_dashboard', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('recentActivities', $data);
                $this->assertInstanceOf(\Illuminate\Support\Collection::class, $data['recentActivities']);
                return true;
            }), [])
            ->andReturnSelf();

        $controller = new AdminController();
        $controller->dashboard();
    }
}
