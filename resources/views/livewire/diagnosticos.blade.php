<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Diagnósticos</h2>
        <button class="btn btn-primary" wire:click="openModal"><i class="bi bi-plus-circle"></i> Nuevo Diagnóstico</button>
    </div>

    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Buscar diagnóstico..." wire:model="search">
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Código CIE</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($diagnosticos as $diagnostico)
                <tr>
                    <td>{{ $diagnostico->paciente->nombre }} {{ $diagnostico->paciente->apellido }}</td>
                    <td>{{ $diagnostico->codigo_cie }}</td>
                    <td>{{ $diagnostico->descripcion }}</td>
                    <td>{{ $diagnostico->fecha_diagnostico }}</td>
                    <td>
                        @if($diagnostico->estado == 'activo')
                            <span class="badge bg-danger">Activo</span>
                        @elseif($diagnostico->estado == 'en_tratamiento')
                            <span class="badge bg-warning">En Tratamiento</span>
                        @elseif($diagnostico->estado == 'remitido')
                            <span class="badge bg-info">Remitido</span>
                        @else
                            <span class="badge bg-success">Alta</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" wire:click="edit({{ $diagnostico->id }})"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $diagnostico->id }})" onclick="return confirm('¿Está seguro?')"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $diagnosticos->links() }}
    </div>

    @if($modalOpen)
    <div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5)" wire:click="closeModal">
        <div class="modal-dialog" wire:click.stop>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $diagnosticoId ? 'Editar' : 'Nuevo' }} Diagnóstico</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <form wire:submit.prevent="{{ $diagnosticoId ? 'update' : 'save' }}">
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
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Código CIE</label>
                                <input type="text" class="form-control" wire:model="codigo_cie">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Fecha</label>
                                <input type="date" class="form-control" wire:model="fecha_diagnostico" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Descripción</label>
                            <textarea class="form-control" wire:model="descripcion" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Detalles</label>
                            <textarea class="form-control" wire:model="detalles"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Estado</label>
                            <select class="form-select" wire:model="estado">
                                <option value="activo">Activo</option>
                                <option value="en_tratamiento">En Tratamiento</option>
                                <option value="remitido">Remitido</option>
                                <option value="alta">Alta</option>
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
