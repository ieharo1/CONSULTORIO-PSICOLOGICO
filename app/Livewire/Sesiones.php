<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Sesion;
use App\Models\Paciente;
use Livewire\WithPagination;

class Sesiones extends Component
{
    use WithPagination;
    
    public $search = '';
    public $modalOpen = false;
    public $sesionId;
    public $paciente_id, $fecha_hora, $duracion_minutos, $estado, $notas_publicas, $notas_privadas, $tareas;
    public $pacientes;

    protected $rules = [
        'paciente_id' => 'required',
        'fecha_hora' => 'required',
        'duracion_minutos' => 'required',
    ];

    public function mount()
    {
        $this->pacientes = Paciente::all();
    }

    public function render()
    {
        $sesiones = Sesion::with('paciente')
            ->when($this->search, function($q) {
                $q->whereHas('paciente', function($pq) {
                    $pq->where('nombre', 'like', '%'.$this->search.'%')
                       ->orWhere('apellido', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('fecha_hora', 'desc')
            ->paginate(10);
            
        return view('livewire.sesiones', compact('sesiones'));
    }

    public function openModal()
    {
        $this->resetFields();
        $this->modalOpen = true;
    }

    public function closeModal()
    {
        $this->modalOpen = false;
    }

    public function resetFields()
    {
        $this->sesionId = null;
        $this->paciente_id = '';
        $this->fecha_hora = '';
        $this->duracion_minutos = 50;
        $this->estado = 'programada';
        $this->notas_publicas = '';
        $this->notas_privadas = '';
        $this->tareas = '';
    }

    public function save()
    {
        $this->validate();
        
        Sesion::create([
            'paciente_id' => $this->paciente_id,
            'fecha_hora' => $this->fecha_hora,
            'duracion_minutos' => $this->duracion_minutos,
            'estado' => $this->estado,
            'notas_publicas' => $this->notas_publicas,
            'notas_privadas' => $this->notas_privadas,
            'tareas' => $this->tareas,
        ]);

        $this->closeModal();
        session()->flash('message', 'Sesión programada');
    }

    public function edit($id)
    {
        $sesion = Sesion::find($id);
        $this->sesionId = $sesion->id;
        $this->paciente_id = $sesion->paciente_id;
        $this->fecha_hora = $sesion->fecha_hora->format('Y-m-d H:i');
        $this->duracion_minutos = $sesion->duracion_minutos;
        $this->estado = $sesion->estado;
        $this->notas_publicas = $sesion->notas_publicas;
        $this->notas_privadas = $sesion->notas_privadas;
        $this->tareas = $sesion->tareas;
        $this->modalOpen = true;
    }

    public function update()
    {
        $sesion = Sesion::find($this->sesionId);
        $sesion->update([
            'paciente_id' => $this->paciente_id,
            'fecha_hora' => $this->fecha_hora,
            'duracion_minutos' => $this->duracion_minutos,
            'estado' => $this->estado,
            'notas_publicas' => $this->notas_publicas,
            'notas_privadas' => $this->notas_privadas,
            'tareas' => $this->tareas,
        ]);

        $this->closeModal();
        session()->flash('message', 'Sesión actualizada');
    }

    public function delete($id)
    {
        Sesion::find($id)->delete();
        session()->flash('message', 'Sesión eliminada');
    }
}
