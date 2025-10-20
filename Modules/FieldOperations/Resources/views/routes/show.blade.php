@extends('core::layouts.master')

@section('title', 'Detalle de Ruta')
@section('page-title', 'Ruta #' . $route->id)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-map-marked-alt"></i> Detalle de Ruta</h5>
                    <a href="{{ route('field-operations.routes.edit', $route->id) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Fecha:</label>
                        <p class="fw-bold">{{ $route->date->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Zona:</label>
                        <p><span class="badge bg-info">{{ $route->zone }}</span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Orden:</label>
                        <p class="fw-bold">{{ $route->order }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Estado:</label>
                        <p>
                            @if($route->status == 'pending')
                                <span class="badge bg-warning">Pendiente</span>
                            @elseif($route->status == 'in_progress')
                                <span class="badge bg-primary">En Progreso</span>
                            @elseif($route->status == 'completed')
                                <span class="badge bg-success">Completada</span>
                            @else
                                <span class="badge bg-danger">Cancelada</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($route->start_coordinates)
                <div class="mb-3">
                    <label class="text-muted">Coordenadas de Inicio:</label>
                    <p class="fw-bold">{{ $route->start_coordinates }}</p>
                </div>
                @endif

                @if($route->end_coordinates)
                <div class="mb-3">
                    <label class="text-muted">Coordenadas de Fin:</label>
                    <p class="fw-bold">{{ $route->end_coordinates }}</p>
                </div>
                @endif
            </div>
        </div>

        @if($route->installations && $route->installations->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tools"></i> Instalaciones de esta Ruta</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Contrato</th>
                                <th>Técnico</th>
                                <th>Fecha Programada</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($route->installations as $installation)
                            <tr>
                                <td>#{{ $installation->id }}</td>
                                <td>#{{ $installation->contract_id }}</td>
                                <td>{{ $installation->technician->first_name ?? 'N/A' }}</td>
                                <td>{{ $installation->scheduled_date->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($installation->status == 'scheduled')
                                        <span class="badge bg-warning">Programada</span>
                                    @elseif($installation->status == 'in_progress')
                                        <span class="badge bg-primary">En Progreso</span>
                                    @elseif($installation->status == 'completed')
                                        <span class="badge bg-success">Completada</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($installation->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('field-operations.installations.show', $installation->id) }}" class="action-btn" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información</h5>
            </div>
            <div class="card-body">
                <p><strong>Creada:</strong> {{ $route->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Última actualización:</strong> {{ $route->updated_at->format('d/m/Y H:i') }}</p>
                <p><strong>Total de instalaciones:</strong> {{ $route->installations->count() ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
