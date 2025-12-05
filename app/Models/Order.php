<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // 1. Asignación Masiva
    protected $fillable = ['order_number', 'user_id', 'total'];

    // 2. Relación Eloquent
    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        // Una orden "pertenece a" un usuario (belongsTo)
        // Usamos \App\Models\User::class para referenciar el modelo User
        return $this->belongsTo(\App\Models\User::class);
    }
}
