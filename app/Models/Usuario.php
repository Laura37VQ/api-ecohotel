<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    // Nombre de la tabla
    protected $table = 'usuarios';

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'nombres',
        'apellidos',
        'documento_identidad',
        'fecha_nacimiento',
        'correo',
        'telefono',
        'direccion',
        'usuario',
        'contraseña',
        'rol',
    ];

    // Deshabilitar timestamps automáticos (created_at, updated_at)
    public $timestamps = false;
}
