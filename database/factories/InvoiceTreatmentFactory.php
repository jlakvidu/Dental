<?php

namespace Database\Factories;

use App\Models\InvoiceTreatment;
use App\Models\Invoice;
use App\Models\TreatmentSubCategoriesOne;
use App\Models\TreatmentSubCategoriesTwo;
use App\Models\Treatment;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceTreatmentFactory extends Factory
{
    protected $model = InvoiceTreatment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'treatMent' => Treatment::factory()->create()->name, // assumes Treatment model and factory exist
            'subtype_id' => TreatmentSubCategoriesOne::factory(),
            'position_id' => TreatmentSubCategoriesTwo::factory(),
        ];
    }
}
