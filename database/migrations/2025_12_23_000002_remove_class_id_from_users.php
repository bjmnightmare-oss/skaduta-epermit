<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menghapus kolom class_id dari tabel users karena tidak digunakan lagi.
     * Aplikasi sekarang menggunakan grade dan major langsung di users table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus foreign key jika ada (sudah dihapus di migration sebelumnya, tapi untuk aman)
            if (Schema::hasColumn('users', 'class_id')) {
                // Coba hapus foreign key dulu
                try {
                    $table->dropForeign(['class_id']);
                } catch (\Exception $e) {
                    // Foreign key mungkin sudah tidak ada
                }
                // Hapus kolom
                $table->dropColumn('class_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('class_id')->nullable()->after('parent_phone');
        });
    }
};

