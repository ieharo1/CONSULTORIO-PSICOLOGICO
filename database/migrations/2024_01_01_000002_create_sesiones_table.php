<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained()->onDelete('cascade');
            $table->dateTime('fecha_hora');
            $table->integer('duracion_minutos')->default(50);
            $table->enum('estado', ['programada', 'realizada', 'cancelada', ' reprogramada'])->default('programada');
            $table->text('notas_publicas')->nullable();
            $table->text('notas_privadas')->nullable();
            $table->text('tareas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones');
    }
};
