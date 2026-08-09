<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Puesto extends Model
{
    protected $table = 'puestos';

    protected $fillable = [
        'puesto',
    ];

    public function empleados(): HasMany
    {
        return $this->hasMany(
            Empleado::class,
            'id_puesto'
        );
    }
}