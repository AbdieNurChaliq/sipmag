<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Student;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'Mitra Kaltim Tech',
            'industry' => 'Teknologi Informasi',
            'location' => 'Samarinda',
            'contact_person' => 'Rina S.',
            'contact_email' => 'rina@kaltimtech.id',
        ]);

        Supervisor::create([
            'name' => 'Dr. Ahmad Fauzi',
            'email' => 'ahmad.fauzi@umkt.ac.id',
            'phone' => '081234567890',
        ]);

        $student = Student::create([
            'student_number' => '210001',
            'name' => 'Rina Putri',
            'email' => 'rina.putri@student.umkt.ac.id',
            'major' => 'Teknik Informatika',
            'phone' => '082345678901',
        ]);

        $company = Company::first();
        $supervisor = Supervisor::first();

        $internship = $company->internships()->create([
            'title' => 'Frontend Developer Magang',
            'description' => 'Pengembangan antarmuka aplikasi web menggunakan Laravel dan JavaScript.',
            'location' => 'Samarinda',
            'status' => 'open',
        ]);

        Application::create([
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'supervisor_id' => $supervisor->id,
            'status' => 'pending',
            'report_path' => null,
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
