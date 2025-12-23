<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Permit extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'permit_type_id', 
        'permit_date',
        'start_time',
        'end_time',
        'reason',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'verification_code'
    ];

    protected $casts = [
        'permit_date' => 'date',
        'approved_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($permit) {
            $permit->verification_code = Str::random(10);
        });
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function type()
    {
        return $this->belongsTo(PermitType::class, 'permit_type_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}