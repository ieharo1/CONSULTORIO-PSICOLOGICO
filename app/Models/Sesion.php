<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sesion extends Model
{
    protected $fillable = [
        'paciente_id',
        'fecha_hora',
        'duracion_minutos',
        'estado',
        'notas_publicas',
        'notas_privadas',
        'tareas',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }
}
