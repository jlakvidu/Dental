<?php

namespace Database\Factories;

use App\Models\TreatmentSubCategoriesTwo;
use Illuminate\Database\Eloquent\Factories\Factory;

class TreatmentSubCategoriesTwoFactory extends Factory
{
    protected $model = TreatmentSubCategoriesTwo::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->word,
            'description' => $this->faker->optional()->sentence,
        ];
    }
}
