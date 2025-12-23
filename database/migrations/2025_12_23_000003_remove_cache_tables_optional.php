<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * ⚠️ PENTING: Migration ini HANYA dijalankan jika Anda sudah ganti ke FILE-BASED CACHE!
     * 
     * Sebelum menjalankan migration ini:
     * 1. Update .env: CACHE_STORE=file
     * 2. Atau update config/cache.php: 'default' => 'file'
     * 3. Clear cache: php artisan cache:clear
     * 4. Test: php artisan config:cache (harus tersimpan ke file, bukan database)
     * 
     * Menghapus tabel cache dan cache_locks karena sudah ganti ke file-based cache.
     * File-based cache lebih cocok untuk aplikasi kecil dan tidak membebani database.
     */
    public function up(): void
    {
        // Hapus tabel cache (hanya jika sudah ganti ke file-based cache)
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate cache table
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        // Recreate cache_locks table
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }
};

