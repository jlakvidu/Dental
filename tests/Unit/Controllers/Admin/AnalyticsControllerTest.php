<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Http\Controllers\Admin\AnalyticsController;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Response;

class AnalyticsControllerTest extends TestCase
{
    public function testExportPDF()
    {
        // Mock the PDF facade
        PDF::shouldReceive('loadView')
            ->once()
            ->with('admin.reports.analytics_pdf', Mockery::type('array'))
            ->andReturnSelf();

        PDF::shouldReceive('download')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn(new Response('PDF content', 200, [
                'Content-Type' => 'application/pdf',
            ]));

        // Create an instance of the controller
        $controller = new AnalyticsController();

        // Call the exportPDF method
        $response = $controller->exportPDF();

        // Assert the response is correct
        $this->assertEquals(200, $response->status());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('PDF content', $response->getContent());
    }
}
