<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Paciente;
use Livewire\WithPagination;

class Pacientes extends Component
{
    use WithPagination;
    
    public $search = '';
    public $modalOpen = false;
    public $pacienteId;
    public $nombre, $apellido, $cedula, $fecha_nacimiento, $genero, $telefono, $email, $direccion, $motivo_consulta;

    protected $rules = [
        'nombre' => 'required',
        'apellido' => 'required',
        'cedula' => 'required|unique:pacientes',
        'fecha_nacimiento' => 'required|date',
        'genero' => 'required',
        'telefono' => 'required',
    ];

    public function render()
    {
        $pacientes = Paciente::where('nombre', 'like', '%'.$this->search.'%')
            ->orWhere('apellido', 'like', '%'.$this->search.'%')
            ->orWhere('cedula', 'like', '%'.$this->search.'%')
            ->paginate(10);
            
        return view('livewire.pacientes', compact('pacientes'));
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
        $this->pacienteId = null;
        $this->nombre = '';
        $this->apellido = '';
        $this->cedula = '';
        $this->fecha_nacimiento = '';
        $this->genero = '';
        $this->telefono = '';
        $this->email = '';
        $this->direccion = '';
        $this->motivo_consulta = '';
    }

    public function save()
    {
        $this->validate();
        
        Paciente::create([
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'cedula' => $this->cedula,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'genero' => $this->genero,
            'telefono' => $this->telefono,
            'email' => $this->email,
            'direccion' => $this->direccion,
            'motivo_consulta' => $this->motivo_consulta,
        ]);

        $this->closeModal();
        session()->flash('message', 'Paciente registrado exitosamente');
    }

    public function edit($id)
    {
        $paciente = Paciente::find($id);
        $this->pacienteId = $paciente->id;
        $this->nombre = $paciente->nombre;
        $this->apellido = $paciente->apellido;
        $this->cedula = $paciente->cedula;
        $this->fecha_nacimiento = $paciente->fecha_nacimiento;
        $this->genero = $paciente->genero;
        $this->telefono = $paciente->telefono;
        $this->email = $paciente->email;
        $this->direccion = $paciente->direccion;
        $this->motivo_consulta = $paciente->motivo_consulta;
        $this->modalOpen = true;
    }

    public function update()
    {
        $this->validate(['cedula' => 'required']);
        
        $paciente = Paciente::find($this->pacienteId);
        $paciente->update([
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'cedula' => $this->cedula,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'genero' => $this->genero,
            'telefono' => $this->telefono,
            'email' => $this->email,
            'direccion' => $this->direccion,
            'motivo_consulta' => $this->motivo_consulta,
        ]);

        $this->closeModal();
        session()->flash('message', 'Paciente actualizado');
    }

    public function delete($id)
    {
        Paciente::find($id)->delete();
        session()->flash('message', 'Paciente eliminado');
    }
}
