<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email', 
        'password',
        'role',
        'phone',
        'parent_phone',
        'class_id',
        'nisn',
        'address',
        'grade',
        'major'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationship dengan kelas (untuk siswa)
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    // Relationship dengan kelas yang diajar (untuk guru)
    public function teachingClass()
    {
        return $this->hasOne(Classes::class, 'teacher_id');
    }

    // Izin yang diajukan siswa
    public function studentPermits()
    {
        return $this->hasMany(Permit::class, 'student_id');
    }

    // Izin yang disetujui/ditolak guru
    public function approvedPermits()
    {
        return $this->hasMany(Permit::class, 'approved_by');
    }

    // Cek apakah user adalah guru
    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    // Cek apakah user adalah siswa
    public function isStudent()
    {
        return $this->role === 'student';
    }
}