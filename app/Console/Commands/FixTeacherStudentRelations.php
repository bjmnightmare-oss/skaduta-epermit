<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Classes;
use App\Models\Permit;

class FixTeacherStudentRelations extends Command
{
    protected $signature = 'fix:teacher-student-relations';
    protected $description = 'Memperbaiki relasi antara guru, kelas, dan siswa';

    public function handle()
    {
        $this->info('Memulai perbaikan relasi...');
        
        // 1. Cek dan perbaiki guru yang belum punya kelas
        $teachers = User::where('role', 'teacher')->get();
        foreach ($teachers as $teacher) {
            $class = $teacher->teachingClass;
            if (!$class) {
                $this->warn("Guru {$teacher->name} (ID: {$teacher->id}) belum memiliki kelas.");
                
                // Cari kelas yang belum punya guru
                $availableClass = Classes::whereNull('teacher_id')->first();
                if ($availableClass) {
                    $availableClass->update(['teacher_id' => $teacher->id]);
                    $this->info("  ✓ Menugaskan kelas '{$availableClass->name}' kepada guru {$teacher->name}");
                } else {
                    // Buat kelas baru
                    $newClass = Classes::create([
                        'name' => 'Kelas ' . $teacher->name,
                        'teacher_id' => $teacher->id
                    ]);
                    $this->info("  ✓ Membuat kelas baru '{$newClass->name}' untuk guru {$teacher->name}");
                }
            } else {
                $this->info("  ✓ Guru {$teacher->name} sudah memiliki kelas: {$class->name}");
            }
        }
        
        // 2. Cek dan perbaiki siswa yang belum punya kelas
        $studentsWithoutClass = User::where('role', 'student')->whereNull('class_id')->get();
        if ($studentsWithoutClass->count() > 0) {
            $this->warn("Ditemukan {$studentsWithoutClass->count()} siswa yang belum memiliki kelas:");
            
            // Ambil kelas pertama yang ada dan punya guru
            $firstClass = Classes::whereNotNull('teacher_id')->first();
            if ($firstClass) {
                foreach ($studentsWithoutClass as $student) {
                    $student->update(['class_id' => $firstClass->id]);
                    $this->info("  ✓ Menugaskan siswa {$student->name} ke kelas {$firstClass->name}");
                }
            } else {
                $this->error("  ✗ Tidak ada kelas yang tersedia. Silakan buat kelas terlebih dahulu.");
            }
        }
        
        // 3. Cek siswa yang sudah mengajukan izin tapi belum punya kelas
        $permits = Permit::with('student')->get();
        $permitsWithoutClass = $permits->filter(function ($permit) {
            return $permit->student && !$permit->student->class_id;
        });
        
        if ($permitsWithoutClass->count() > 0) {
            $this->warn("Ditemukan {$permitsWithoutClass->count()} izin dari siswa yang belum memiliki kelas:");
            
            // Ambil kelas pertama yang ada dan punya guru
            $firstClass = Classes::whereNotNull('teacher_id')->first();
            if ($firstClass) {
                foreach ($permitsWithoutClass as $permit) {
                    if ($permit->student && !$permit->student->class_id) {
                        $permit->student->update(['class_id' => $firstClass->id]);
                        $this->info("  ✓ Menugaskan siswa {$permit->student->name} (punya izin) ke kelas {$firstClass->name}");
                    }
                }
            }
        }
        
        // 4. Tampilkan ringkasan
        $this->newLine();
        $this->info('Ringkasan:');
        $this->table(
            ['Guru', 'Kelas', 'Jumlah Siswa'],
            User::where('role', 'teacher')->get()->map(function ($teacher) {
                $class = $teacher->teachingClass;
                return [
                    $teacher->name,
                    $class ? $class->name : 'TIDAK ADA',
                    $class ? $class->students()->count() : 0
                ];
            })
        );
        
        // 5. Cek permits yang tidak terhubung
        $permits = Permit::with('student')->get();
        $orphanPermits = $permits->filter(function ($permit) {
            return !$permit->student || !$permit->student->class_id;
        });
        
        if ($orphanPermits->count() > 0) {
            $this->warn("Ditemukan {$orphanPermits->count()} izin dari siswa yang belum memiliki kelas:");
            foreach ($orphanPermits as $permit) {
                $studentName = $permit->student ? $permit->student->name : 'TIDAK ADA';
                $this->warn("  - Permit ID: {$permit->id}, Student: {$studentName}");
            }
        }
        
        $this->newLine();
        $this->info('Perbaikan selesai!');
        
        return 0;
    }
}

