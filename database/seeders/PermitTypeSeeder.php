<?php

namespace Database\Seeders;

use App\Models\PermitType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermitTypeSeeder extends Seeder
{
    public function run()
    {
        $types = [
            ['name' => 'Izin Sakit', 'description' => 'Izin karena sakit', 'max_days' => 1],
            ['name' => 'Izin Acara Keluarga', 'description' => 'Izin untuk acara keluarga', 'max_days' => 1],
            ['name' => 'Izin Tugas Sekolah', 'description' => 'Izin untuk tugas sekolah', 'max_days' => 1],
            ['name' => 'Lainnya', 'description' => 'Izin lainnya', 'max_days' => 1],
        ];

        foreach ($types as $type) {
            PermitType::create($type);
        }
    }
}