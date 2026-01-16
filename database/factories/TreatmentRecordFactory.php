<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TreatmentRecord>
 */
class TreatmentRecordFactory extends Factory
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
            'appointment_id' => null,
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'tooth_number' => $this->faker->numerify('###'),
            'cost' => $this->faker->randomFloat(2, 50, 1000),
            'payment_status' => $this->faker->randomElement(['unpaid', 'partially_paid', 'paid']),
            'status' => $this->faker->randomElement(['مخطط', 'قيد التنفيذ', 'مكتمل', 'ملغى']),
        ];
    }
}
