<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sesiones</h2>
        <button class="btn btn-primary" wire:click="openModal"><i class="bi bi-plus-circle"></i> Nueva Sesión</button>
    </div>

    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Buscar sesión..." wire:model="search">
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Fecha/Hora</th>
                    <th>Duración</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sesiones as $sesion)
                <tr>
                    <td>{{ $sesion->paciente->nombre }} {{ $sesion->paciente->apellido }}</td>
                    <td>{{ $sesion->fecha_hora }}</td>
                    <td>{{ $sesion->duracion_minutos }} min</td>
                    <td>
                        @if($sesion->estado == 'programada')
                            <span class="badge bg-primary">Programada</span>
                        @elseif($sesion->estado == 'realizada')
                            <span class="badge bg-success">Realizada</span>
                        @elseif($sesion->estado == 'cancelada')
                            <span class="badge bg-danger">Cancelada</span>
                        @else
                            <span class="badge bg-warning">Reprogramada</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" wire:click="edit({{ $sesion->id }})"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $sesion->id }})" onclick="return confirm('¿Está seguro?')"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $sesiones->links() }}
    </div>

    @if($modalOpen)
    <div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5)" wire:click="closeModal">
        <div class="modal-dialog" wire:click.stop>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $sesionId ? 'Editar' : 'Nueva' }} Sesión</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <form wire:submit.prevent="{{ $sesionId ? 'update' : 'save' }}">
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
                                <label>Fecha/Hora</label>
                                <input type="datetime-local" class="form-control" wire:model="fecha_hora" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Duración (minutos)</label>
                                <input type="number" class="form-control" wire:model="duracion_minutos" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Estado</label>
                            <select class="form-select" wire:model="estado">
                                <option value="programada">Programada</option>
                                <option value="realizada">Realizada</option>
                                <option value="cancelada">Cancelada</option>
                                <option value="reprogramada">Reprogramada</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Notas Públicas</label>
                            <textarea class="form-control" wire:model="notas_publicas"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Notas Privadas (del terapeuta)</label>
                            <textarea class="form-control" wire:model="notas_privadas"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Tareas</label>
                            <textarea class="form-control" wire:model="tareas"></textarea>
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
