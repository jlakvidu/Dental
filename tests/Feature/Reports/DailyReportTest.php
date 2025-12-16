<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Patient;
use Carbon\Carbon;

class DailyReportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the daily report view renders successfully.
     */
    public function testDailyReportViewRendersSuccessfully()
    {
        // Create mock data
        $patients = Patient::factory()->count(3)->create();
        $appointments = Appointment::factory()->count(5)->create([
            'appointment_date' => Carbon::today(),
        ]);
        $invoices = Invoice::factory()->count(2)->create();

        // Mock data for the report
        $data = [
            'date' => Carbon::today()->format('Y-m-d'),
            'appointments' => $appointments,
            'patients' => $patients,
            'total_revenue' => $invoices->sum('totalAmount'),
            'pending_payments' => $invoices->sum('totalAmount') - $invoices->sum('advanceAmount'),
            'invoices' => $invoices,
        ];

        // Render the view
        $view = view('admin.reports.daily_report', $data)->render();

        // Assert the view contains expected content
        $this->assertStringContainsString('Daily Report', $view);
        $this->assertStringContainsString('Total Appointments', $view);
        $this->assertStringContainsString('New Patients', $view);
        $this->assertStringContainsString('Total Revenue', $view);
        $this->assertStringContainsString('Pending Payments', $view);
    }

    /**
     * Test that the daily report contains correct appointment data.
     */
    public function testDailyReportContainsCorrectAppointmentData()
    {
        // Create mock appointments
        $appointments = Appointment::factory()->count(3)->create([
            'appointment_date' => Carbon::today(),
            'status' => 'confirmed',
        ]);

        // Mock data for the report
        $data = [
            'date' => Carbon::today()->format('Y-m-d'),
            'appointments' => $appointments,
            'patients' => collect(),
            'total_revenue' => 0,
            'pending_payments' => 0,
            'invoices' => collect(),
        ];

        // Render the view
        $view = view('admin.reports.daily_report', $data)->render();

        // Assert the view contains appointment data
        foreach ($appointments as $appointment) {
            $this->assertStringContainsString(ucfirst($appointment->status), $view);
        }
    }

    /**
     * Test that the daily report contains correct invoice data.
     */
    public function testDailyReportContainsCorrectInvoiceData()
    {
        // Create mock invoices
        $invoices = Invoice::factory()->count(2)->create();

        // Mock data for the report
        $data = [
            'date' => Carbon::today()->format('Y-m-d'),
            'appointments' => collect(),
            'patients' => collect(),
            'total_revenue' => $invoices->sum('totalAmount'),
            'pending_payments' => $invoices->sum('totalAmount') - $invoices->sum('advanceAmount'),
            'invoices' => $invoices,
        ];

        // Render the view
        $view = view('admin.reports.daily_report', $data)->render();

        // Assert the view contains invoice data
        foreach ($invoices as $invoice) {
            $this->assertStringContainsString('#' . $invoice->id, $view);
            $this->assertStringContainsString('Rs.' . number_format($invoice->totalAmount, 2), $view);
            $this->assertStringContainsString(
                $invoice->totalAmount <= $invoice->advanceAmount ? 'Paid' : 'Pending',
                $view
            );
        }
    }

    /**
     * Test that the daily report handles empty data gracefully.
     */
    public function testDailyReportHandlesEmptyDataGracefully()
    {
        // Mock data for the report
        $data = [
            'date' => Carbon::today()->format('Y-m-d'),
            'appointments' => collect(),
            'patients' => collect(),
            'total_revenue' => 0,
            'pending_payments' => 0,
            'invoices' => collect(),
        ];

        // Render the view
        $view = view('admin.reports.daily_report', $data)->render();

        // Assert the view contains placeholders for empty data
        $this->assertStringContainsString('Total Appointments: 0', $view);
        $this->assertStringContainsString('New Patients: 0', $view);
        $this->assertStringContainsString('Total Revenue: Rs.0.00', $view);
        $this->assertStringContainsString('Pending Payments: Rs.0.00', $view);
    }
}
