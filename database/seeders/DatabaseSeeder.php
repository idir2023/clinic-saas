<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RolePermissionSeeder::class]);

        // Admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@clinicms.com',
            'password' => bcrypt('password'),
            'phone' => '+1234567890',
            'is_active' => true,
        ]);
        $admin->assignRole('Admin');

        // Doctor
        $doctorUser = User::create([
            'name' => 'Dr. Ahmed',
            'email' => 'doctor@clinicms.com',
            'password' => bcrypt('password'),
            'phone' => '+1234567891',
            'is_active' => true,
        ]);
        $doctorUser->assignRole('Doctor');
        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty' => 'Cardiology',
            'license_number' => 'LIC12345',
            'qualification' => 'MD - Cardiology',
            'experience_years' => 10,
            'fee' => 150.00,
        ]);

        foreach (['monday','tuesday','wednesday','thursday','friday'] as $day) {
            DoctorSchedule::create([
                'doctor_id' => $doctor->id,
                'day_of_week' => $day,
                'start_time' => '09:00',
                'end_time' => '17:00',
                'is_active' => true,
                'slot_duration' => 30,
                'max_patients_per_slot' => 1,
            ]);
        }

        // Patient
        $patientUser = User::create([
            'name' => 'Sara Mohamed',
            'email' => 'patient@clinicms.com',
            'password' => bcrypt('password'),
            'phone' => '+1234567892',
            'is_active' => true,
        ]);
        $patientUser->assignRole('Patient');
        Patient::create([
            'user_id' => $patientUser->id,
            'first_name' => 'Sara',
            'last_name' => 'Mohamed',
            'email' => 'patient@clinicms.com',
            'phone' => '+1234567892',
            'date_of_birth' => '1995-06-15',
            'gender' => 'female',
            'blood_group' => 'A+',
        ]);
    }
}
