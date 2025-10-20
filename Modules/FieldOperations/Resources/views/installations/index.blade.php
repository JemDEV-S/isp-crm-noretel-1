@extends('core::layouts.master')

@section('title', 'Instalaciones')
@section('page-title', 'Gestión de Instalaciones')

@section('content')
<div class="row mb-3">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Programadas</h6>
                <h3 class="text-warning">{{ $stats['scheduled'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">En Progreso</h6>
                <h3 class="text-primary">{{ $stats['in_progress'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Completadas</h6>
                <h3 class="text-success">{{ $stats['completed'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Canceladas</h6>
                <h3 class="text-danger">{{ $stats['cancelled'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-tools"></i> Lista de Instalaciones</h5>
                    <a href="{{ route('field-operations.installations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Instalación
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Todos los estados</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Programada</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>En Progreso</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completada</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="Desde">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="Hasta">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filtrar</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Contrato</th>
                                <th>Cliente</th>
                                <th>Técnico</th>
                                <th>Fecha Programada</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($installations as $installation)
                            <tr>
                                <td>#{{ $installation->id }}</td>
                                <td>#{{ $installation->contract_id }}</td>
                                <td>{{ $installation->contract->customer->first_name ?? 'N/A' }} {{ $installation->contract->customer->last_name ?? '' }}</td>
                                <td>{{ $installation->technician->first_name ?? 'N/A' }}</td>
                                <td>{{ $installation->scheduled_date->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($installation->status == 'scheduled')
                                        <span class="badge bg-warning">Programada</span>
                                    @elseif($installation->status == 'in_progress')
                                        <span class="badge bg-primary">En Progreso</span>
                                    @elseif($installation->status == 'completed')
                                        <span class="badge bg-success">Completada</span>
                                    @elseif($installation->status == 'cancelled')
                                        <span class="badge bg-danger">Cancelada</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($installation->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btn-group">
                                        <a href="{{ route('field-operations.installations.show', $installation->id) }}" class="action-btn" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('field-operations.installations.edit', $installation->id) }}" class="action-btn" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($installation->status == 'scheduled')
                                        <form action="{{ route('field-operations.installations.start', $installation->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="action-btn" title="Iniciar">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay instalaciones registradas</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(isset($installations) && method_exists($installations, 'links'))
                <div class="mt-3">
                    {{ $installations->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
