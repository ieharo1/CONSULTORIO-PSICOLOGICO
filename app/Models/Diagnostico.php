<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diagnostico extends Model
{
    protected $fillable = [
        'paciente_id',
        'codigo_cie',
        'descripcion',
        'detalles',
        'fecha_diagnostico',
        'estado',
    ];

    protected $casts = [
        'fecha_diagnostico' => 'date',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }
}
