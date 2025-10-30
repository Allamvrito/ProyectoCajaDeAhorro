<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aportacion extends Model
{
    protected $table = 'aportaciones';
    protected $primaryKey = 'id_aportacion';
    public $timestamps = false;

    protected $fillable = [
        'id_persona',
        'anio',
        'mes',
        'monto',
        'multa',
        'fecha_pago',
        'estado_pago',
        'estado',
        'creado_por',
        'fecha_creacion',
        'actualizado_por',
        'fecha_actualizacion',
    ];

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function actualizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actualizado_por');
    }
}
