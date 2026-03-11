<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Pacientes;
use App\Livewire\Sesiones;
use App\Livewire\Evaluaciones;
use App\Livewire\Diagnosticos;
use App\Livewire\Tratamientos;

Route::get('/', Dashboard::class)->name('dashboard');
Route::get('/pacientes', Pacientes::class)->name('pacientes');
Route::get('/sesiones', Sesiones::class)->name('sesiones');
Route::get('/evaluaciones', Evaluaciones::class)->name('evaluaciones');
Route::get('/diagnosticos', Diagnosticos::class)->name('diagnosticos');
Route::get('/tratamientos', Tratamientos::class)->name('tratamientos');
