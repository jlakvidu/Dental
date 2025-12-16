<?php

namespace Database\Factories;

use App\Models\TreatmentSubCategoriesOne;
use App\Models\Treatment;
use Illuminate\Database\Eloquent\Factories\Factory;

class TreatmentSubCategoriesOneFactory extends Factory
{
    protected $model = TreatmentSubCategoriesOne::class;

    public function definition(): array
    {
        return [
            'treatment_id' => Treatment::factory(), // Create a related treatment automatically
            'name' => $this->faker->word,
            'description' => $this->faker->optional()->sentence,
            'showDropDown' => $this->faker->boolean,
        ];
    }
}
