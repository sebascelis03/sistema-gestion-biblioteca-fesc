<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Socio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'direccion',
        'membresia',
    ];

    /**
     * Define la relación: Un Socio puede tener muchos Préstamos.
     */
    public function prestamos(): HasMany
    {
        return $this->hasMany(Prestamo::class);
    }
}