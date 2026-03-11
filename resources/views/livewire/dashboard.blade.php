<div>
    <h1 class="mb-4">Dashboard - Consultorio Psicológico</h1>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people"></i> Pacientes</h5>
                    <h2>{{ $pacientesCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar-week"></i> Sesiones Semana</h5>
                    <h2>{{ $sesionesSemana }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar-day"></i> Sesiones Hoy</h5>
                    <h2>{{ $sesionesHoy }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-person-heart"></i> Pacientes Activos</h5>
                    <h2>{{ $pacientesActivos }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Información</h5>
                </div>
                <div class="card-body">
                    <p>Bienvenido al sistema de gestión del consultorio psicológico.</p>
                    <p>Use el menú de navegación para acceder a los diferentes módulos.</p>
                </div>
            </div>
        </div>
    </div>
</div>
