<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Diagnostico;
use App\Models\Paciente;
use Livewire\WithPagination;

class Diagnosticos extends Component
{
    use WithPagination;
    
    public $search = '';
    public $modalOpen = false;
    public $diagnosticoId;
    public $paciente_id, $codigo_cie, $descripcion, $detalles, $fecha_diagnostico, $estado;
    public $pacientes;

    protected $rules = [
        'paciente_id' => 'required',
        'descripcion' => 'required',
        'fecha_diagnostico' => 'required|date',
    ];

    public function mount()
    {
        $this->pacientes = Paciente::all();
    }

    public function render()
    {
        $diagnosticos = Diagnostico::with('paciente')
            ->when($this->search, function($q) {
                $q->where('descripcion', 'like', '%'.$this->search.'%')
                  ->orWhere('codigo_cie', 'like', '%'.$this->search.'%');
            })
            ->orderBy('fecha_diagnostico', 'desc')
            ->paginate(10);
            
        return view('livewire.diagnosticos', compact('diagnosticos'));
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
        $this->diagnosticoId = null;
        $this->paciente_id = '';
        $this->codigo_cie = '';
        $this->descripcion = '';
        $this->detalles = '';
        $this->fecha_diagnostico = '';
        $this->estado = 'activo';
    }

    public function save()
    {
        $this->validate();
        
        Diagnostico::create([
            'paciente_id' => $this->paciente_id,
            'codigo_cie' => $this->codigo_cie,
            'descripcion' => $this->descripcion,
            'detalles' => $this->detalles,
            'fecha_diagnostico' => $this->fecha_diagnostico,
            'estado' => $this->estado,
        ]);

        $this->closeModal();
        session()->flash('message', 'Diagnóstico registrado');
    }

    public function edit($id)
    {
        $diagnostico = Diagnostico::find($id);
        $this->diagnosticoId = $diagnostico->id;
        $this->paciente_id = $diagnostico->paciente_id;
        $this->codigo_cie = $diagnostico->codigo_cie;
        $this->descripcion = $diagnostico->descripcion;
        $this->detalles = $diagnostico->detalles;
        $this->fecha_diagnostico = $diagnostico->fecha_diagnostico;
        $this->estado = $diagnostico->estado;
        $this->modalOpen = true;
    }

    public function update()
    {
        $diagnostico = Diagnostico::find($this->diagnosticoId);
        $diagnostico->update([
            'paciente_id' => $this->paciente_id,
            'codigo_cie' => $this->codigo_cie,
            'descripcion' => $this->descripcion,
            'detalles' => $this->detalles,
            'fecha_diagnostico' => $this->fecha_diagnostico,
            'estado' => $this->estado,
        ]);

        $this->closeModal();
        session()->flash('message', 'Diagnóstico actualizado');
    }

    public function delete($id)
    {
        Diagnostico::find($id)->delete();
        session()->flash('message', 'Diagnóstico eliminado');
    }
}
