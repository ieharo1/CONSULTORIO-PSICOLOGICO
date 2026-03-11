<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Evaluaciones</h2>
        <button class="btn btn-primary" wire:click="openModal"><i class="bi bi-plus-circle"></i> Nueva Evaluación</button>
    </div>

    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Buscar evaluación..." wire:model="search">
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Evaluación</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evaluaciones as $evaluacion)
                <tr>
                    <td>{{ $evaluacion->paciente->nombre }} {{ $evaluacion->paciente->apellido }}</td>
                    <td>{{ $evaluacion->nombre_evaluacion }}</td>
                    <td>{{ $evaluacion->fecha_aplicacion }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" wire:click="edit({{ $evaluacion->id }})"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $evaluacion->id }})" onclick="return confirm('¿Está seguro?')"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $evaluaciones->links() }}
    </div>

    @if($modalOpen)
    <div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5)" wire:click="closeModal">
        <div class="modal-dialog" wire:click.stop>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $evaluacionId ? 'Editar' : 'Nueva' }} Evaluación</h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <form wire:submit.prevent="{{ $evaluacionId ? 'update' : 'save' }}">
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
                            <label>Nombre de Evaluación</label>
                            <input type="text" class="form-control" wire:model="nombre_evaluacion" required>
                        </div>
                        <div class="mb-3">
                            <label>Fecha de Aplicación</label>
                            <input type="date" class="form-control" wire:model="fecha_aplicacion" required>
                        </div>
                        <div class="mb-3">
                            <label>Resultados</label>
                            <textarea class="form-control" wire:model="resultados"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Interpretación</label>
                            <textarea class="form-control" wire:model="interpretacion"></textarea>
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
