<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitType extends Model
{
    use HasFactory;

    // Tambahkan ini
    protected $fillable = ['name', 'description', 'max_days', 'requires_approval'];
    
    // Optional: jika ingin menggunakan timestamps
    public $timestamps = true;
}