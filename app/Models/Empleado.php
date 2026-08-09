<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Empleado extends Model
{
    protected $table = 'empleados';

    protected $fillable = [
        'codigo',
        'nombres',
        'apellidos',
        'direccion',
        'telefono',
        'fecha_nacimiento',
        'id_puesto',
    ];

    public function puesto(): BelongsTo
    {
        return $this->belongsTo(
            Puesto::class,
            'id_puesto'
        );
    }
}