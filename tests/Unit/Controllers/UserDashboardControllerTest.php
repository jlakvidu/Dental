<?php

namespace Tests\Unit\Controllers;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class UserDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_user_dashboard_with_appointments()
    {
        $user = User::factory()->create();

        // Create a patient associated with the user
        $patient = Patient::factory()->create([
            'user_id' => $user->id, // Ensure the patient is linked to the user
            'mobileNumber' => $user->mobile_number,
        ]);

        // Create upcoming and past appointments linked to the patient
        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'visitDate' => now()->addDays(1), // Upcoming appointment
        ]);
        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'visitDate' => now()->subDays(1), // Past appointment
        ]);

        $this->actingAs($user);

        $response = $this->get(route('user.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('user.user_dashboard');
    }
}
