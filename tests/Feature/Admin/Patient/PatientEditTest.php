<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PatientEditTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the edit patient page renders successfully.
     */
    public function testEditPatientPageRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Send a GET request to the edit patient route
        $response = $this->get(route('admin.patient.edit', $patient->id));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific patient details
        $response->assertSee($patient->name);
        $response->assertSee($patient->mobileNumber);
    }

    /**
     * Test that a patient's details can be updated successfully.
     */
    public function testPatientDetailsCanBeUpdatedSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Send a POST request to update the patient's details
        $response = $this->post(route('admin.patient.update'), [
            'id' => $patient->id,
            'name' => 'Updated Name',
            'address' => 'Updated Address',
            'age' => 35,
            'mobileNumber' => '9876543210',
            'gender' => 'Female',
            'nic' => '987654321V',
            // 'medicalHistory' => 'Updated medical history.',
        ]);


        // Assert the patient's details were updated in the database
        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'name' => 'Updated Name',
            'address' => 'Updated Address',
            'age' => 35,
            'mobileNumber' => '9876543210',
            'gender' => 'Female',
            'nic' => '987654321V',
            // 'medicalHistory' => 'Updated medical history.',
        ]);
    }

    /**
     * Test that validation errors are returned when required fields are missing.
     */
    public function testValidationErrorsWhenRequiredFieldsAreMissing()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create();

        // Send a POST request with missing required fields
        $response = $this->post(route('admin.patient.update'), [
            'id' => $patient->id,
            'name' => '',
            'mobileNumber' => '',
        ]);

        // Assert the response contains validation errors
        $response->assertSessionHasErrors(['name', 'mobileNumber']);
    }
}
