<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestamo extends Model
{
    use HasFactory;

    protected $fillable = [
        'libro_id',
        'socio_id',
        'fecha_prestamo',
        'fecha_devolucion_prevista',
        'fecha_devolucion_real',
        'multa_total',
        'estado',
    ];

    /**
     * Define la relación: Un Préstamo pertenece a un Libro.
     */
    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class);
    }

    /**
     * Define la relación: Un Préstamo pertenece a un Socio.
     */
    public function socio(): BelongsTo
    {
        return $this->belongsTo(Socio::class);
    }
}