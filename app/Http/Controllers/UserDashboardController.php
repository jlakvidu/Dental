<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Carbon\Carbon;

// This controller can be removed as we're using UserController instead
class UserDashboardController extends Controller
{
    // Move this functionality to UserController if needed
    public function index()
    {
        $user = auth()->user();

        // Find the matching patient based on the user's mobile number
        $patient = \App\Models\Patient::where('mobileNumber', $user->mobile_number)->first();

        // If no matching patient found, return empty appointments
        if (!$patient) {
            return view('user.user_dashboard', [
                'upcomingAppointments' => collect(),
                'pastAppointments' => collect()
            ]);
        }

        $upcomingAppointments = Invoice::where('patient_id', $patient->id)
            ->whereDate('visitDate', '>=', Carbon::today())
            ->orderBy('visitDate', 'asc')
            ->with('invoiceTreatment')
            ->get();

        $pastAppointments = Invoice::where('patient_id', $patient->id)
            ->whereDate('visitDate', '<', Carbon::today())
            ->orderBy('visitDate', 'desc')
            ->with('invoiceTreatment')
            ->get();

        return view('user.user_dashboard', compact('upcomingAppointments', 'pastAppointments'));
    }
}
