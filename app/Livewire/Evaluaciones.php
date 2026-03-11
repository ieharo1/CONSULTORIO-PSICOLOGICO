<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Evaluacion;
use App\Models\Paciente;
use Livewire\WithPagination;

class Evaluaciones extends Component
{
    use WithPagination;
    
    public $search = '';
    public $modalOpen = false;
    public $evaluacionId;
    public $paciente_id, $nombre_evaluacion, $fecha_aplicacion, $resultados, $interpretacion;
    public $pacientes;

    protected $rules = [
        'paciente_id' => 'required',
        'nombre_evaluacion' => 'required',
        'fecha_aplicacion' => 'required|date',
    ];

    public function mount()
    {
        $this->pacientes = Paciente::all();
    }

    public function render()
    {
        $evaluaciones = Evaluacion::with('paciente')
            ->when($this->search, function($q) {
                $q->where('nombre_evaluacion', 'like', '%'.$this->search.'%')
                  ->orWhereHas('paciente', function($pq) {
                    $pq->where('nombre', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('fecha_aplicacion', 'desc')
            ->paginate(10);
            
        return view('livewire.evaluaciones', compact('evaluaciones'));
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
        $this->evaluacionId = null;
        $this->paciente_id = '';
        $this->nombre_evaluacion = '';
        $this->fecha_aplicacion = '';
        $this->resultados = '';
        $this->interpretacion = '';
    }

    public function save()
    {
        $this->validate();
        
        Evaluacion::create([
            'paciente_id' => $this->paciente_id,
            'nombre_evaluacion' => $this->nombre_evaluacion,
            'fecha_aplicacion' => $this->fecha_aplicacion,
            'resultados' => $this->resultados,
            'interpretacion' => $this->interpretacion,
        ]);

        $this->closeModal();
        session()->flash('message', 'Evaluación registrada');
    }

    public function edit($id)
    {
        $evaluacion = Evaluacion::find($id);
        $this->evaluacionId = $evaluacion->id;
        $this->paciente_id = $evaluacion->paciente_id;
        $this->nombre_evaluacion = $evaluacion->nombre_evaluacion;
        $this->fecha_aplicacion = $evaluacion->fecha_aplicacion;
        $this->resultados = $evaluacion->resultados;
        $this->interpretacion = $evaluacion->interpretacion;
        $this->modalOpen = true;
    }

    public function update()
    {
        $evaluacion = Evaluacion::find($this->evaluacionId);
        $evaluacion->update([
            'paciente_id' => $this->paciente_id,
            'nombre_evaluacion' => $this->nombre_evaluacion,
            'fecha_aplicacion' => $this->fecha_aplicacion,
            'resultados' => $this->resultados,
            'interpretacion' => $this->interpretacion,
        ]);

        $this->closeModal();
        session()->flash('message', 'Evaluación actualizada');
    }

    public function delete($id)
    {
        Evaluacion::find($id)->delete();
        session()->flash('message', 'Evaluación eliminada');
    }
}
