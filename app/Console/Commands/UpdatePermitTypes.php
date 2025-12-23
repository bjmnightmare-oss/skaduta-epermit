<?php

namespace App\Console\Commands;

use App\Models\PermitType;
use Illuminate\Console\Command;

class UpdatePermitTypes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permit-types:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update permit types to new format without day limits';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating permit types...');

        $types = [
            ['name' => 'Izin Sakit', 'description' => 'Izin karena sakit', 'max_days' => 1],
            ['name' => 'Izin Acara Keluarga', 'description' => 'Izin untuk acara keluarga', 'max_days' => 1],
            ['name' => 'Izin Tugas Sekolah', 'description' => 'Izin untuk tugas sekolah', 'max_days' => 1],
            ['name' => 'Lainnya', 'description' => 'Izin lainnya', 'max_days' => 1],
        ];

        // Ambil semua jenis izin yang ada
        $existingTypes = PermitType::all();
        
        // Update jenis izin yang sudah ada berdasarkan urutan
        foreach ($existingTypes as $index => $existingType) {
            if (isset($types[$index])) {
                $existingType->update($types[$index]);
                $this->info("Updated ID {$existingType->id}: {$existingType->name} -> {$types[$index]['name']}");
            }
        }

        // Buat jenis izin baru jika kurang dari 4
        $currentCount = PermitType::count();
        if ($currentCount < 4) {
            for ($i = $currentCount; $i < 4; $i++) {
                PermitType::create($types[$i]);
                $this->info("Created: {$types[$i]['name']}");
            }
        }

        // Hapus jenis izin yang lebih dari 4 (jika ada)
        if ($currentCount > 4) {
            $excessTypes = PermitType::skip(4)->take($currentCount - 4)->get();
            $firstType = PermitType::first();
            
            foreach ($excessTypes as $excessType) {
                // Update semua permit yang menggunakan jenis ini ke jenis pertama
                \DB::table('permits')
                    ->where('permit_type_id', $excessType->id)
                    ->update(['permit_type_id' => $firstType->id]);
                
                $excessType->delete();
                $this->info("Deleted excess permit type: {$excessType->name}");
            }
        }

        $this->info('Permit types updated successfully!');
        
        return Command::SUCCESS;
    }
}

