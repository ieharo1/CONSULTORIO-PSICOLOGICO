<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Paciente;
use App\Models\Sesion;

class Dashboard extends Component
{
    public $pacientesCount;
    public $sesionesSemana;
    public $sesionesHoy;
    public $pacientesActivos;

    public function mount()
    {
        $this->pacientesCount = Paciente::count();
        $this->sesionesSemana = Sesion::whereBetween('fecha_hora', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $this->sesionesHoy = Sesion::whereDate('fecha_hora', today())->count();
        $this->pacientesActivos = Paciente::whereHas('sesiones', function($q) {
            $q->where('fecha_hora', '>=', now()->subMonths(3));
        })->count();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
