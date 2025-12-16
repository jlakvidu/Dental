<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PatientIndexTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the patient index page renders successfully.
     */
    public function testPatientIndexPageRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create mock patients
        Patient::factory()->count(5)->create();

        // Send a GET request to the patient index route
        $response = $this->get(route('admin.patient.index'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific text
        $response->assertSee('Patient Management');
        $response->assertSee('Add New Patient');
    }

    /**
     * Test that the patient search functionality works.
     */
    public function testPatientSearchFunctionality()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create mock patients
        Patient::factory()->create(['name' => 'John Doe', 'mobileNumber' => '1234567890']);
        Patient::factory()->create(['name' => 'Jane Smith', 'mobileNumber' => '9876543210']);

        // Send a GET request with a search keyword
        $response = $this->get(route('admin.patient.index', ['keyword' => 'John']));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains the searched patient
        $response->assertSee('John Doe');
        $response->assertDontSee('Jane Smith');
    }

    /**
     * Test that the patient list is paginated.
     */
    public function testPatientListIsPaginated()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create mock patients
        Patient::factory()->count(15)->create();

        // Send a GET request to the patient index route
        $response = $this->get(route('admin.patient.index'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains pagination links
        $response->assertSee('Next');
        $response->assertSee('Previous');
    }

    /**
     * Test that the patient filter functionality works.
     */
    public function testPatientFilterFunctionality()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create mock patients
        Patient::factory()->create(['name' => 'Recent Patient', 'created_at' => now()]);
        Patient::factory()->create(['name' => 'Old Patient', 'created_at' => now()->subYear()]);

        // Send a GET request with a filter
        $response = $this->get(route('admin.patient.index', ['filter' => 'recent']));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains the filtered patient
        $response->assertSee('Recent Patient');
    }
}
