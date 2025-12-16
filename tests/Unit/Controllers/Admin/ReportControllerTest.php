<?php

namespace Tests\Unit\Controllers\Admin;

use App\Http\Controllers\Admin\ReportController;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_daily_report_generates_pdf()
    {
        // Mock the PDF facade
        Pdf::shouldReceive('loadView')
            ->once()
            ->with('admin.reports.daily_report', \Mockery::on(function ($data) {
                $this->assertArrayHasKey('date', $data);
                $this->assertEquals(now()->format('Y-m-d'), $data['date']);
                return true;
            }))
            ->andReturnSelf();

        Pdf::shouldReceive('download')
            ->once()
            ->with('daily-report-' . now()->format('Y-m-d') . '.pdf')
            ->andReturn(response('PDF content', 200, ['Content-Type' => 'application/pdf']));

        // Call the controller method
        $controller = new ReportController();
        $response = $controller->exportDailyReport();

        // Assert the response
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }
}
