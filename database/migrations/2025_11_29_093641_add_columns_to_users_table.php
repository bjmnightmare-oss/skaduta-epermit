<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['student', 'teacher'])->default('student');
            $table->string('phone')->nullable();
            $table->string('parent_phone')->nullable();
            $table->foreignId('class_id')->nullable()->constrained('classes');
            $table->string('nisn')->nullable();
            $table->text('address')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'parent_phone', 'class_id', 'nisn', 'address']);
        });
    }
};