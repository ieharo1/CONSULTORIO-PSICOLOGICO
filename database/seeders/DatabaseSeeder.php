<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paciente;
use App\Models\Sesion;
use App\Models\Evaluacion;
use App\Models\Diagnostico;
use App\Models\Tratamiento;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Psicólogo',
            'email' => 'admin@psicologia.com',
        ]);

        $paciente1 = Paciente::create([
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'cedula' => '1712345678',
            'fecha_nacimiento' => '1990-05-15',
            'genero' => 'masculino',
            'telefono' => '0991234567',
            'email' => 'juan.perez@email.com',
            'direccion' => 'Av. Principal 123',
            'motivo_consulta' => 'Ansiedad y estrés laboral',
        ]);

        $paciente2 = Paciente::create([
            'nombre' => 'María',
            'apellido' => 'García',
            'cedula' => '1723456789',
            'fecha_nacimiento' => '1985-08-22',
            'genero' => 'femenino',
            'telefono' => '0982345678',
            'email' => 'maria.garcia@email.com',
            'direccion' => 'Calle Secundaria 456',
            'motivo_consulta' => 'Depresión',
        ]);

        Sesion::create([
            'paciente_id' => $paciente1->id,
            'fecha_hora' => now()->subDays(2),
            'duracion_minutos' => 50,
            'estado' => 'realizada',
            'notas_publicas' => 'Sesión de inicio, establecimiento de objetivos terapéuticos.',
            'notas_privadas' => 'Paciente presenta signos de ansiedad moderada.',
        ]);

        Sesion::create([
            'paciente_id' => $paciente2->id,
            'fecha_hora' => now()->addDays(1),
            'duracion_minutos' => 50,
            'estado' => 'programada',
            'notas_publicas' => 'Seguimiento de tratamiento.',
        ]);

        Evaluacion::create([
            'paciente_id' => $paciente1->id,
            'nombre_evaluacion' => 'Inventario de Ansiedad de Beck (BAI)',
            'fecha_aplicacion' => now()->subDays(5),
            'resultados' => 'Puntuación: 18 - Ansiedad leve',
            'interpretacion' => 'El paciente presenta niveles leves de ansiedad.',
        ]);

        Diagnostico::create([
            'paciente_id' => $paciente1->id,
            'codigo_cie' => 'F41.1',
            'descripcion' => 'Trastorno de ansiedad generalizada',
            'detalles' => 'Ansiedad excesiva preocupaciones diarias',
            'fecha_diagnostico' => now()->subDays(10),
            'estado' => 'en_tratamiento',
        ]);

        Diagnostico::create([
            'paciente_id' => $paciente2->id,
            'codigo_cie' => 'F32.1',
            'descripcion' => 'Episodio depresivo moderado',
            'detalles' => 'Estado de ánimo bajo',
            'fecha_diagnostico' => now()->subDays(15),
            'estado' => 'activo',
        ]);

        Tratamiento::create([
            'paciente_id' => $paciente1->id,
            'nombre' => 'Terapia Cognitivo-Conductual',
            'descripcion' => '12 sesiones semanales',
            'objetivos' => 'Reducir niveles de ansiedad',
            'estado' => 'activo',
            'fecha_inicio' => now()->subDays(10),
        ]);
    }
}
