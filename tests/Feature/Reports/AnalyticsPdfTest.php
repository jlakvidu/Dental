<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsPdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the analytics PDF report is generated successfully.
     */
    public function testAnalyticsPdfIsGeneratedSuccessfully()
    {
        // Mock data for the report
        $data = [
            'title' => 'Dental Analytics Report',
            'date' => now()->format('d M, Y'),
            'sections' => [
                'Appointments' => [
                    ['type' => 'Confirmed', 'count' => 50],
                    ['type' => 'Pending', 'count' => 30],
                    ['type' => 'Cancelled', 'count' => 20],
                ],
                'Revenue' => [
                    ['month' => 'January', 'amount' => 5000],
                    ['month' => 'February', 'amount' => 4500],
                ],
            ],
        ];

        // Generate the PDF using the view
        $pdf = Pdf::loadView('admin.reports.analytics_pdf', $data);

        // Save the PDF to a temporary location
        $filePath = 'reports/test_analytics_report.pdf';
        Storage::fake('local');
        Storage::put($filePath, $pdf->output());

        // Assert the file exists
        $this->assertTrue(Storage::exists($filePath));

        // Clean up
        Storage::delete($filePath);
    }

    /**
     * Test that the analytics PDF view renders correctly.
     */
    public function testAnalyticsPdfViewRendersCorrectly()
    {
        // Mock data for the report
        $data = [
            'title' => 'Dental Analytics Report',
            'date' => now()->format('d M, Y'),
            'sections' => [
                'Appointments' => [
                    ['type' => 'Confirmed', 'count' => 50],
                    ['type' => 'Pending', 'count' => 30],
                    ['type' => 'Cancelled', 'count' => 20],
                ],
                'Revenue' => [
                    ['month' => 'January', 'amount' => 5000],
                    ['month' => 'February', 'amount' => 4500],
                ],
            ],
        ];

        // Render the view
        $view = view('admin.reports.analytics_pdf', $data)->render();

        // Assert the view contains expected content
        $this->assertStringContainsString('Dental Analytics Report', $view);
        $this->assertStringContainsString('Generated on:', $view);
    }
}
