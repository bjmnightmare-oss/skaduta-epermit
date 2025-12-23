<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    use HasFactory;

    protected $table = 'classes';
    
    protected $fillable = ['name', 'teacher_id'];

    // Guru yang mengajar kelas ini
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Siswa yang berada di kelas ini
    public function students()
    {
        return $this->hasMany(User::class, 'class_id')->where('role', 'student');
    }

    // Izin dari siswa di kelas ini
    public function permits()
    {
        return $this->hasManyThrough(Permit::class, User::class, 'class_id', 'student_id');
    }

    // Izin pending dari siswa di kelas ini
    public function pendingPermits()
    {
        return $this->permits()->where('status', 'pending');
    }
}