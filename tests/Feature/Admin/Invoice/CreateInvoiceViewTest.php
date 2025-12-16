<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateInvoiceViewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the create invoice view renders correctly.
     */
    public function testCreateInvoiceViewRendersSuccessfully()
    {
        // Create an admin user and authenticate
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create a mock patient
        $patient = Patient::factory()->create([
            'name' => 'John Doe',
            'age' => 35,
            'gender' => 'Male',
            'address' => '123 Main Street',
            'mobileNumber' => '1234567890',
            'nic' => '123456789V',
        ]);

        // Send a GET request to the create invoice route
        $response = $this->get(route('admin.invoice.create', ['id' => $patient->id]));

        // Assert the response status is 200
        $response->assertStatus(200);

        // Assert the view contains specific patient details
        $response->assertSee('Create New Invoice');
        $response->assertSeeText("Patient #{$patient->id}");
        $response->assertSee($patient->name);
        $response->assertSee($patient->age);
        $response->assertSee($patient->gender);
        $response->assertSee($patient->address);
        $response->assertSee($patient->mobileNumber);
        $response->assertSee($patient->nic);

        // Assert the view contains treatment selection elements
        $response->assertSee('Treatment Selection');
        $response->assertSee('Treatment Type');
        $response->assertSee('Subtype');
        $response->assertSee('Position');
        $response->assertSee('Add Treatment');

        // Assert the view contains invoice details elements
        $response->assertSee('Invoice Details');
        $response->assertSee('Other Note');
        $response->assertSee('Next Visit Date');
        $response->assertSee('Total');
        $response->assertSee('Advance');
        $response->assertSee('Balance');
        $response->assertSee('Save Invoice');
    }
}
