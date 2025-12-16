<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PatientCreateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the create patient page renders successfully.
     */
    public function testCreatePatientPageRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Send a GET request to the create patient route
        $response = $this->get(route('admin.patient.create'));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific text
        $response->assertSee('Create Patient');
        $response->assertSee('Add a new patient to the system');
    }

    /**
     * Test that a new patient can be created successfully.
     */
    public function testNewPatientCanBeCreatedSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Send a POST request to create a new patient
        $response = $this->post(route('admin.patient.create'), [
            'name' => 'John Doe',
            'address' => '123 Main Street',
            'age' => 30,
            'mobileNumber' => '9876543210',
            'gender' => 'Male',
            'nic' => '123456789V',
            // 'medicalHistory' => 'No known allergies.',
        ]);


        // Assert the patient was created in the database
        $this->assertDatabaseHas('patients', [
            'name' => 'John Doe',
            'address' => '123 Main Street',
            'age' => 30,
            'mobileNumber' => '9876543210',
            'gender' => 'Male',
            'nic' => '123456789V',
            // 'medicalHistory' => 'No known allergies.',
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

        // Send a POST request with missing required fields
        $response = $this->post(route('admin.patient.create'), [
            'name' => '',
            'mobileNumber' => '',
        ]);

        // Assert the response contains validation errors
        $response->assertSessionHasErrors(['name', 'mobileNumber']);
    }
}
