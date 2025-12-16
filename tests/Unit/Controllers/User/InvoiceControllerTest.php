<?php

namespace Tests\Unit\Controllers\User;

use App\Models\Invoice;
use App\Models\InvoiceTreatment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_user_invoices()
    {
        $user = User::factory()->create();
        $patient = Patient::factory()->create(['user_id' => $user->id, 'name' => $user->name]);
        Invoice::factory()->count(3)->create(['patient_id' => $patient->id]);

        $this->actingAs($user);

        $response = $this->get(route('user.invoices'));

        $response->assertStatus(200);
        $response->assertViewIs('user.invoices.index');
        $response->assertViewHas('invoices');
    }

    public function test_get_my_invoices_returns_json()
    {
        $user = User::factory()->create();
        $patient = Patient::factory()->create(['user_id' => $user->id, 'name' => $user->name]);
        Invoice::factory()->count(3)->create(['patient_id' => $patient->id]);

        $this->actingAs($user);

        $response = $this->get(route('user.api.invoices'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'patient_id',
                    'otherNote',
                    'visitDate',
                    'totalAmount',
                    'advanceAmount',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    public function test_view_displays_single_invoice()
    {
        $user = User::factory()->create();
        $patient = Patient::factory()->create(['user_id' => $user->id, 'name' => $user->name]);
        $invoice = Invoice::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($user);

        $response = $this->get(route('user.invoices.view', $invoice->id));

        $response->assertStatus(200);
        $response->assertViewIs('user.invoices.view');
        $response->assertViewHas('invoice', $invoice);
    }
}
