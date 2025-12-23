<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Hanya hapus jika foreign key benar-benar ada
        $this->safeDropForeignKeys();
    }
    
    private function safeDropForeignKeys(): void
    {
        // Cek apakah tabel users ada
        if (!Schema::hasTable('users')) {
            return;
        }
        
        // Nonaktifkan foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            // Cek foreign key dengan query SQL langsung
            $foreignKeys = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = ?
                AND TABLE_NAME = 'users'
                AND REFERENCED_TABLE_NAME IS NOT NULL
                AND COLUMN_NAME = 'class_id'
            ", [DB::getDatabaseName()]);
            
            foreach ($foreignKeys as $fk) {
                try {
                    // Gunakan raw SQL untuk menghindari error Laravel
                    DB::statement("ALTER TABLE `users` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
                } catch (\Exception $e) {
                    // Skip jika error - foreign key mungkin sudah tidak ada
                }
            }
            
            // Juga coba hapus dengan nama umum menggunakan raw SQL
            $commonNames = [
                'users_class_id_foreign',
                'users_class_id_foreign_key',
                'fk_users_class_id'
            ];
            
            foreach ($commonNames as $fkName) {
                try {
                    DB::statement("ALTER TABLE `users` DROP FOREIGN KEY `{$fkName}`");
                } catch (\Exception $e) {
                    // Skip error - foreign key tidak ada
                }
            }
        } catch (\Exception $e) {
            // Skip semua error
        } finally {
            // Aktifkan kembali foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Biasanya tidak perlu rollback untuk fix seperti ini
    }
};