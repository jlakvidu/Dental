<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\User;

class InvoicesPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the invoices page renders successfully for an authenticated user.
     */
    public function testInvoicesPageRendersSuccessfully()
    {
        // Authenticate as a user
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create a patient and mock invoices
        $patient = Patient::factory()->create();
        Invoice::factory()->count(3)->create(['patient_id' => $patient->id]);

        $response = $this->get(route('user.invoices'));


        $response->assertStatus(200);
        $response->assertSee('My Invoices');
    }


    /**
     * Test that the invoices page handles empty data gracefully.
     */
    public function testInvoicesPageHandlesEmptyDataGracefully()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('user.invoices'));

        $response->assertSee('No invoices found');
        $response->assertSee('Your invoice history will appear here once you have received treatments.');
    }

    /**
     * Test that unauthenticated users cannot access the invoices page.
     */
    public function testUnauthenticatedUsersCannotAccessInvoicesPage()
    {
        $response = $this->get(route('user.invoices'));

        $response->assertRedirect(route('login'));
    }
}
