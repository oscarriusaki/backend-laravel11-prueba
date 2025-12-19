<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'carnet',
        'correo',
        'telefono',
        'terminos',
    ];

    protected $casts = [
        'terminos' => 'boolean',
    ];
}
