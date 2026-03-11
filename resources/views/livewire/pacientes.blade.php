<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Pacientes</h2>
        <button class="btn btn-primary" wire:click="openModal"><i class="bi bi-plus-circle"></i> Nuevo Paciente</button>
    </div>

    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Buscar paciente..." wire:model="search">
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Fecha Nac.</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pacientes as $paciente)
                <tr>
                    <td>{{ $paciente->nombre }} {{ $paciente->apellido }}</td>
                    <td>{{ $paciente->cedula }}</td>
                    <td>{{ $paciente->telefono }}</td>
                    <td>{{ $paciente->email }}</td>
                    <td>{{ $paciente->fecha_nacimiento }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" wire:click="edit({{ $paciente->id }})"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $paciente->id }})" onclick="return confirm('¿Está seguro?')"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $pacientes->links() }}
    </div>

    @if($modalOpen)
    <div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5)" wire:click="closeModal">
        <div class="modal-dialog" wire:click.stop>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $pacienteId ? 'Editar' : 'Nuevo' }} Paciente</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <form wire:submit.prevent="{{ $pacienteId ? 'update' : 'save' }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Nombre</label>
                                <input type="text" class="form-control" wire:model="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Apellido</label>
                                <input type="text" class="form-control" wire:model="apellido" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Cédula</label>
                                <input type="text" class="form-control" wire:model="cedula" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Fecha Nacimiento</label>
                                <input type="date" class="form-control" wire:model="fecha_nacimiento" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Género</label>
                                <select class="form-select" wire:model="genero" required>
                                    <option value="">Seleccione</option>
                                    <option value="masculino">Masculino</option>
                                    <option value="femenino">Femenino</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" wire:model="telefono" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" wire:model="email">
                        </div>
                        <div class="mb-3">
                            <label>Dirección</label>
                            <textarea class="form-control" wire:model="direccion"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Motivo de Consulta</label>
                            <textarea class="form-control" wire:model="motivo_consulta"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
