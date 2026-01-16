<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'date' => $this->faker->dateTimeBetween('+1 days', '+2 months'),
            'time' => $this->faker->time(),
            'status' => $this->faker->randomElement(['مجدول', 'مكتمل', 'تم الإلغاء', 'لايوجد']),
            'notes' => $this->faker->paragraph(),
        ];
    }
}
