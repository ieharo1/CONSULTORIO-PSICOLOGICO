<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Tratamientos</h2>
        <button class="btn btn-primary" wire:click="openModal"><i class="bi bi-plus-circle"></i> Nuevo Tratamiento</button>
    </div>

    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Buscar tratamiento..." wire:model="search">
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Nombre</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tratamientos as $tratamiento)
                <tr>
                    <td>{{ $tratamiento->paciente->nombre }} {{ $tratamiento->paciente->apellido }}</td>
                    <td>{{ $tratamiento->nombre }}</td>
                    <td>{{ $tratamiento->fecha_inicio }}</td>
                    <td>{{ $tratamiento->fecha_fin }}</td>
                    <td>
                        @if($tratamiento->estado == 'activo')
                            <span class="badge bg-primary">Activo</span>
                        @elseif($tratamiento->estado == 'completado')
                            <span class="badge bg-success">Completado</span>
                        @else
                            <span class="badge bg-secondary">Suspendido</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" wire:click="edit({{ $tratamiento->id }})"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $tratamiento->id }})" onclick="return confirm('¿Está seguro?')"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $tratamientos->links() }}
    </div>

    @if($modalOpen)
    <div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5)" wire:click="closeModal">
        <div class="modal-dialog" wire:click.stop>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $tratamientoId ? 'Editar' : 'Nuevo' }} Tratamiento</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <form wire:submit.prevent="{{ $tratamientoId ? 'update' : 'save' }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Paciente</label>
                            <select class="form-select" wire:model="paciente_id" required>
                                <option value="">Seleccione</option>
                                @foreach($pacientes as $paciente)
                                    <option value="{{ $paciente->id }}">{{ $paciente->nombre }} {{ $paciente->apellido }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Nombre</label>
                            <input type="text" class="form-control" wire:model="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label>Descripción</label>
                            <textarea class="form-control" wire:model="descripcion"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Objetivos</label>
                            <textarea class="form-control" wire:model="objetivos"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Fecha Inicio</label>
                                <input type="date" class="form-control" wire:model="fecha_inicio" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Fecha Fin</label>
                                <input type="date" class="form-control" wire:model="fecha_fin">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Estado</label>
                            <select class="form-select" wire:model="estado">
                                <option value="activo">Activo</option>
                                <option value="completado">Completado</option>
                                <option value="suspendido">Suspendido</option>
                            </select>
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
