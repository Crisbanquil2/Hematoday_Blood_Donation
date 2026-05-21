<?php

namespace Database\Seeders;

use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HematodaySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@hematoday.test'],
            [
                'name' => 'HemaToday Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        );

        $h1 = Hospital::query()->firstOrCreate(
            ['name' => 'Manila Central Blood Center'],
            [
                'address' => '123 Rizal Ave, Manila',
                'phone' => '+63 2 000 0001',
                'email' => 'blood@manila-central.test',
                'operating_hours' => 'Mon–Sat 8:00–17:00',
                'is_active' => true,
            ],
        );

        $h2 = Hospital::query()->firstOrCreate(
            ['name' => 'Cebu Regional Hospital'],
            [
                'address' => '456 Osmeña Blvd, Cebu City',
                'phone' => '+63 32 000 0002',
                'email' => 'donations@cebu-regional.test',
                'operating_hours' => 'Daily 7:00–19:00',
                'is_active' => true,
            ],
        );

        $h3 = Hospital::query()->firstOrCreate(
            ['name' => 'Davao Heart & Blood Institute'],
            [
                'address' => '789 Quimpo Blvd, Davao City',
                'phone' => '+63 82 000 0003',
                'email' => 'bloodbank@davao-hbi.test',
                'operating_hours' => 'Mon–Fri 9:00–16:00',
                'is_active' => true,
            ],
        );

        BloodRequest::query()->firstOrCreate(
            [
                'hospital_id' => $h1->id,
                'blood_type' => 'O-',
                'status' => 'pending',
            ],
            [
                'units_needed' => 8,
                'units_fulfilled' => 1,
                'urgency' => 'high',
                'notes' => 'Post-operative ward surge',
            ],
        );

        BloodRequest::query()->firstOrCreate(
            [
                'hospital_id' => $h2->id,
                'blood_type' => 'A+',
                'status' => 'approved',
            ],
            [
                'units_needed' => 12,
                'units_fulfilled' => 4,
                'urgency' => 'normal',
                'notes' => 'Scheduled surgeries next week',
            ],
        );

        $donor = User::query()->firstOrCreate(
            ['email' => 'donor@hematoday.test'],
            [
                'name' => 'Sample Donor',
                'password' => Hash::make('password'),
                'role' => 'donor',
                'blood_type' => 'O+',
                'phone' => '+63 900 000 0000',
                'gender' => 'female',
                'address' => 'Sample City',
                'id_type' => 'National ID',
                'id_number' => 'PH-123456789',
                'medical_history' => [
                    'fever_recent' => 'no',
                    'medications' => 'no',
                    'tattoo_recent' => 'no',
                    'pregnancy' => 'no',
                    'chronic_illness' => 'no',
                ],
            ],
        );

        Donation::query()->firstOrCreate(
            [
                'user_id' => $donor->id,
                'hospital_id' => $h1->id,
                'donation_date' => now()->subMonths(2)->toDateString(),
                'status' => 'completed',
            ],
            [
                'volume_ml' => 450,
            ],
        );

        Donation::query()->firstOrCreate(
            [
                'user_id' => $donor->id,
                'hospital_id' => $h2->id,
                'donation_date' => now()->subMonth()->toDateString(),
                'status' => 'completed',
            ],
            [
                'volume_ml' => 450,
            ],
        );

        Donation::query()->firstOrCreate(
            [
                'user_id' => $donor->id,
                'hospital_id' => $h1->id,
                'donation_date' => now()->addDays(5)->toDateString(),
                'status' => 'pending',
            ],
            [
                'notes' => 'Morning slot preferred if available.',
                'volume_ml' => 450,
            ],
        );
    }
}
