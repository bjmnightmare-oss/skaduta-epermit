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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('grade', ['X', 'XI', 'XII'])->nullable()->after('class_id');
            $table->enum('major', ['TKJ A', 'TKJ B', 'TKJ', 'AKL', 'ATPH', 'TSM', 'TKR'])->nullable()->after('grade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['grade', 'major']);
        });
    }
};
