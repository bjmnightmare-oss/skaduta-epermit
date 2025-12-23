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
        // Ubah enum role menjadi hanya student dan teacher
        // Untuk MySQL/MariaDB, kita perlu menggunakan raw SQL
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('student', 'teacher') DEFAULT 'student'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke enum dengan 4 nilai (jika diperlukan rollback)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('student', 'teacher', 'admin', 'parent') DEFAULT 'student'");
    }
};
