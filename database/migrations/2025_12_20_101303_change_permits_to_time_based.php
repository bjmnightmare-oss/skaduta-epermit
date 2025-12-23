<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah kolom baru berbasis waktu jika belum ada (nullable dulu)
        Schema::table('permits', function (Blueprint $table) {
            if (!Schema::hasColumn('permits', 'permit_date')) {
                $table->date('permit_date')->nullable()->after('permit_type_id');
            }
            if (!Schema::hasColumn('permits', 'start_time')) {
                $table->time('start_time')->nullable()->after('permit_date');
            }
            if (!Schema::hasColumn('permits', 'end_time')) {
                $table->time('end_time')->nullable()->after('start_time');
            }
        });
        
        // Update data yang ada: jika ada start_date, gunakan sebagai permit_date
        if (Schema::hasColumn('permits', 'start_date')) {
            \DB::statement("UPDATE permits SET permit_date = CASE WHEN start_date IS NOT NULL AND start_date != '0000-00-00' THEN start_date ELSE CURDATE() END WHERE permit_date IS NULL");
            \DB::statement("UPDATE permits SET start_time = '08:00:00' WHERE start_time IS NULL");
            \DB::statement("UPDATE permits SET end_time = '16:00:00' WHERE end_time IS NULL");
        } else {
            // Jika tidak ada start_date, set default untuk data yang ada
            \DB::statement("UPDATE permits SET permit_date = CURDATE() WHERE permit_date IS NULL");
            \DB::statement("UPDATE permits SET start_time = '08:00:00' WHERE start_time IS NULL");
            \DB::statement("UPDATE permits SET end_time = '16:00:00' WHERE end_time IS NULL");
        }
        
        // Ubah kolom menjadi NOT NULL setelah data diupdate
        Schema::table('permits', function (Blueprint $table) {
            $table->date('permit_date')->nullable(false)->change();
            $table->time('start_time')->nullable(false)->change();
            $table->time('end_time')->nullable(false)->change();
        });
        
        // Hapus kolom lama jika ada
        Schema::table('permits', function (Blueprint $table) {
            if (Schema::hasColumn('permits', 'start_date')) {
                $table->dropColumn(['start_date']);
            }
            if (Schema::hasColumn('permits', 'end_date')) {
                $table->dropColumn(['end_date']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permits', function (Blueprint $table) {
            // Hapus kolom baru
            $table->dropColumn(['permit_date', 'start_time', 'end_time']);
            
            // Kembalikan kolom lama
            $table->date('start_date')->after('permit_type_id');
            $table->date('end_date')->after('start_date');
        });
    }
};
