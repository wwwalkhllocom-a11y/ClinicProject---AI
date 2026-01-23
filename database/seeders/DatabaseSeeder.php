<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\TreatmentRecord;
use App\Models\Payment;
use App\Models\Surgery;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user only if not exists
        if (!User::where('email', 'Abdulrahman@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Abdulrahman',
                'email' => 'Abdulrahman@example.com',
                'password' => bcrypt('123456789'),
                'email_verified_at' => now()
            ]);
        }

        // Create additional users only if count is low
        if (User::count() < 6) {
            User::factory(5)->create();
        }

        // Create patients
        Patient::factory(20)->create();

        // Create appointments
        Appointment::factory(30)->create();

        // Create treatment records
        TreatmentRecord::factory(25)->create();

        // Create surgeries
        Surgery::factory(15)->create();

        // Create payments
        Payment::factory(40)->create();
    }
}
