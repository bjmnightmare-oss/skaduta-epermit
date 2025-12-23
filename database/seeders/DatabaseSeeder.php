<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama
        \App\Models\User::truncate();
        \App\Models\Classes::truncate();
        \App\Models\PermitType::truncate();
        \App\Models\Permit::truncate();

        // Seed permit types
        $this->call(PermitTypeSeeder::class);

        // Buat guru
        $teacher = \App\Models\User::create([
            'name' => 'Bu Guru Matematika',
            'email' => 'guru@skaduta.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'phone' => '081234567890'
        ]);

        // Buat kelas
        $class = \App\Models\Classes::create([
            'name' => 'XII IPA 1 - SKADUTA',
            'teacher_id' => $teacher->id
        ]);

        // Buat siswa
        $students = [
            [
                'name' => 'Andi Siswa',
                'email' => 'andi@skaduta.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'class_id' => $class->id,
                'nisn' => '123456789001',
                'phone' => '081234567891',
                'parent_phone' => '081234567892'
            ],
            [
                'name' => 'Budi Siswa', 
                'email' => 'budi@skaduta.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'class_id' => $class->id,
                'nisn' => '123456789002',
                'phone' => '081234567893',
                'parent_phone' => '081234567894'
            ],
            [
                'name' => 'Citra Siswi',
                'email' => 'citra@skaduta.com',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'class_id' => $class->id,
                'nisn' => '123456789003',
                'phone' => '081234567895',
                'parent_phone' => '081234567896'
            ],
        ];

        foreach ($students as $studentData) {
            \App\Models\User::create($studentData);
        }

        // Buat beberapa contoh izin
        $permitTypes = \App\Models\PermitType::all();

        foreach ($students as $index => $studentData) {
            $student = \App\Models\User::where('email', $studentData['email'])->first();
            
            // Buat izin pending
            \App\Models\Permit::create([
                'student_id' => $student->id,
                'permit_type_id' => $permitTypes->random()->id,
                'permit_date' => now()->addDays($index),
                'start_time' => '08:00',
                'end_time' => '10:00',
                'reason' => 'Izin karena ada keperluan keluarga yang penting dan harus dihadiri.',
                'status' => 'pending'
            ]);

            // Buat izin approved
            \App\Models\Permit::create([
                'student_id' => $student->id,
                'permit_type_id' => $permitTypes->random()->id,
                'permit_date' => now()->subDays(5),
                'start_time' => '09:00',
                'end_time' => '12:00',
                'reason' => 'Izin sakit demam dan harus beristirahat di rumah.',
                'status' => 'approved',
                'approved_by' => $teacher->id,
                'approved_at' => now()->subDays(5)
            ]);
        }

        $this->command->info('✅ DATA CONTOH BERHASIL DIBUAT!');
        $this->command->info('================================');
        $this->command->info('GURU: guru@skaduta.com / password123');
        $this->command->info('SISWA: andi@skaduta.com / password123');
        $this->command->info('SISWA: budi@skaduta.com / password123');
        $this->command->info('SISWA: citra@skaduta.com / password123');
        $this->command->info('================================');
    }
}