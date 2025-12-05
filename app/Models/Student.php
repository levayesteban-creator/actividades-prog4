<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Esto nos permite a nosotros guardar estos datos masivamente
    protected $fillable = ['name', 'email', 'dni'];
}
