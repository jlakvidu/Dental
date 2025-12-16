<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'address' => $this->faker->address,
            'mobileNumber' => $this->faker->phoneNumber,
            'age' => $this->faker->numberBetween(1, 100),
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'nic' => $this->faker->unique()->bothify('#########V'),
            'user_id' => User::factory(), // creates a related user automatically
            'lastVisit' => $this->faker->optional()->date(),
            'balance' => $this->faker->randomFloat(2, 0, 1000),
        ];
    }
}
