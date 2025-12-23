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
        // CEK DULU APAKAH TABEL users ADA
        if (!Schema::hasTable('users')) {
            return;
        }

        // Nonaktifkan foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            // Cek apakah foreign key ada sebelum menghapus
            $foreignKeys = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = ?
                AND TABLE_NAME = 'users'
                AND REFERENCED_TABLE_NAME IS NOT NULL
                AND COLUMN_NAME = 'class_id'
            ", [DB::getDatabaseName()]);
            
            // Hapus foreign key yang ada menggunakan raw SQL
            foreach ($foreignKeys as $fk) {
                try {
                    DB::statement("ALTER TABLE `users` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
                } catch (\Exception $e) {
                    // Skip jika error
                }
            }
            
            // Juga coba hapus dengan nama umum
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
        
        // METHOD 2: Jika ingin hapus kolom class_id sepenuhnya
        // Schema::table('users', function (Blueprint $table) {
        //     if (Schema::hasColumn('users', 'class_id')) {
        //         // Hapus foreign key dulu
        //         try {
        //             $table->dropForeign(['class_id']);
        //         } catch (\Exception $e) {
        //             // Skip jika tidak ada
        //         }
        //         
        //         // Baru hapus kolom
        //         $table->dropColumn('class_id');
        //     }
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Untuk rollback, biasanya tidak perlu melakukan apa-apa
        // karena ini hanya fix untuk error
    }
};