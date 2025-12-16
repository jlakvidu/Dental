<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(), // creates a related patient automatically
            'otherNote' => $this->faker->optional()->sentence,
            'visitDate' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'totalAmount' => $this->faker->randomFloat(2, 500, 5000),
            'advanceAmount' => $this->faker->randomFloat(2, 100, 1000),
        ];
    }
}
