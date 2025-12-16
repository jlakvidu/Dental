<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    /**
     * Generate the analytics report PDF.
     */
    public function generateAnalyticsPdf()
    {
        // Example data for the report
        $data = [
            'title' => 'Dental Analytics Report',
            'date' => now()->format('d M, Y'),
            // Add more data as needed
        ];

        // Load the Blade view and pass the data
        $pdf = PDF::loadView('admin.reports.analytics_pdf', $data);

        // Return the PDF as a download
        return $pdf->download('analytics_report.pdf');
    }
}
