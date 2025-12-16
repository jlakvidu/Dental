<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // assumes users table and User model/factory exist
            'patient_id' => Patient::factory(), // assumes patients table and Patient model/factory exist
            'appointment_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'appointment_time' => $this->faker->time('H:i:s'),
            'notes' => $this->faker->sentence,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
            'otherNote' => $this->faker->optional()->sentence,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
