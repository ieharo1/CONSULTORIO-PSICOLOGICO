<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tratamiento;
use App\Models\Paciente;
use Livewire\WithPagination;

class Tratamientos extends Component
{
    use WithPagination;
    
    public $search = '';
    public $modalOpen = false;
    public $tratamientoId;
    public $paciente_id, $nombre, $descripcion, $objetivos, $estado, $fecha_inicio, $fecha_fin;
    public $pacientes;

    protected $rules = [
        'paciente_id' => 'required',
        'nombre' => 'required',
        'fecha_inicio' => 'required|date',
    ];

    public function mount()
    {
        $this->pacientes = Paciente::all();
    }

    public function render()
    {
        $tratamientos = Tratamiento::with('paciente')
            ->when($this->search, function($q) {
                $q->where('nombre', 'like', '%'.$this->search.'%');
            })
            ->orderBy('fecha_inicio', 'desc')
            ->paginate(10);
            
        return view('livewire.tratamientos', compact('tratamientos'));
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
        $this->tratamientoId = null;
        $this->paciente_id = '';
        $this->nombre = '';
        $this->descripcion = '';
        $this->objetivos = '';
        $this->estado = 'activo';
        $this->fecha_inicio = '';
        $this->fecha_fin = '';
    }

    public function save()
    {
        $this->validate();
        
        Tratamiento::create([
            'paciente_id' => $this->paciente_id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'objetivos' => $this->objetivos,
            'estado' => $this->estado,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
        ]);

        $this->closeModal();
        session()->flash('message', 'Tratamiento registrado');
    }

    public function edit($id)
    {
        $tratamiento = Tratamiento::find($id);
        $this->tratamientoId = $tratamiento->id;
        $this->paciente_id = $tratamiento->paciente_id;
        $this->nombre = $tratamiento->nombre;
        $this->descripcion = $tratamiento->descripcion;
        $this->objetivos = $tratamiento->objetivos;
        $this->estado = $tratamiento->estado;
        $this->fecha_inicio = $tratamiento->fecha_inicio;
        $this->fecha_fin = $tratamiento->fecha_fin;
        $this->modalOpen = true;
    }

    public function update()
    {
        $tratamiento = Tratamiento::find($this->tratamientoId);
        $tratamiento->update([
            'paciente_id' => $this->paciente_id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'objetivos' => $this->objetivos,
            'estado' => $this->estado,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
        ]);

        $this->closeModal();
        session()->flash('message', 'Tratamiento actualizado');
    }

    public function delete($id)
    {
        Tratamiento::find($id)->delete();
        session()->flash('message', 'Tratamiento eliminado');
    }
}
