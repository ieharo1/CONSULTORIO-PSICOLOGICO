<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluacion extends Model
{
    protected $fillable = [
        'paciente_id',
        'nombre_evaluacion',
        'fecha_aplicacion',
        'resultados',
        'interpretacion',
        'puntuaciones',
    ];

    protected $casts = [
        'fecha_aplicacion' => 'date',
        'puntuaciones' => 'array',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }
}
