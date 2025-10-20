@extends('core::layouts.master')

@section('title', 'Detalles del Nodo')
@section('page-title', 'Detalles del Nodo de Red')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-server"></i> {{ $node->name }}</h5>
                <div>
                    <a href="{{ route('network-infrastructure.nodes.edit', $node->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('network-infrastructure.nodes.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Información General</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">ID:</th>
                                <td>{{ $node->id }}</td>
                            </tr>
                            <tr>
                                <th>Nombre:</th>
                                <td>{{ $node->name }}</td>
                            </tr>
                            <tr>
                                <th>Tipo de Nodo:</th>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst($node->node_type) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>
                                    <span class="badge bg-{{ $node->status === 'active' ? 'success' : ($node->status === 'maintenance' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($node->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-muted">Ubicación</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Dirección:</th>
                                <td>{{ $node->location }}</td>
                            </tr>
                            <tr>
                                <th>Coordenadas:</th>
                                <td>{{ $node->coordinates ?? 'No especificadas' }}</td>
                            </tr>
                            <tr>
                                <th>Tipo de Conexión:</th>
                                <td>{{ $node->connection_type ? ucfirst($node->connection_type) : 'No especificado' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Capacidad</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Utilizado: {{ $node->used_capacity }} / {{ $node->total_capacity }}</span>
                            <span>{{ $node->total_capacity > 0 ? round(($node->used_capacity / $node->total_capacity) * 100, 2) : 0 }}%</span>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-{{ $node->total_capacity > 0 && ($node->used_capacity / $node->total_capacity) > 0.8 ? 'danger' : (($node->used_capacity / $node->total_capacity) > 0.6 ? 'warning' : 'success') }}"
                                 role="progressbar"
                                 style="width: {{ $node->total_capacity > 0 ? ($node->used_capacity / $node->total_capacity) * 100 : 0 }}%">
                                {{ $node->used_capacity }} / {{ $node->total_capacity }}
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Capacidad Disponible: {{ $node->total_capacity - $node->used_capacity }} conexiones</small>
                        </div>
                    </div>
                </div>

                @if($node->technical_configuration)
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-muted">Configuración Técnica</h6>
                        <div class="alert alert-light">
                            <pre class="mb-0">{{ $node->technical_configuration }}</pre>
                        </div>
                    </div>
                </div>
                @endif

                <hr>

                <div class="row">
                    <div class="col-12">
                        <h6 class="text-muted">Información de Registro</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="20%">Creado:</th>
                                <td>{{ $node->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <th>Última Actualización:</th>
                                <td>{{ $node->updated_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if($node->networkEquipment && $node->networkEquipment->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-network-wired"></i> Equipamiento Asociado</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Modelo</th>
                                <th>IP</th>
                                <th>Puertos</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($node->networkEquipment as $equipment)
                            <tr>
                                <td>{{ ucfirst($equipment->type) }}</td>
                                <td>{{ $equipment->model }}</td>
                                <td><code>{{ $equipment->ip }}</code></td>
                                <td>{{ $equipment->used_ports }} / {{ $equipment->total_ports }}</td>
                                <td>
                                    <span class="badge bg-{{ $equipment->status === 'active' ? 'success' : 'danger' }}">
                                        {{ ucfirst($equipment->status) }}
                                    </span>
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

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Estadísticas</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h3 class="mb-0">{{ $node->networkEquipment ? $node->networkEquipment->count() : 0 }}</h3>
                    <small class="text-muted">Equipos Conectados</small>
                </div>
                <hr>
                <div class="text-center mb-3">
                    <h3 class="mb-0">{{ $node->networkAlerts ? $node->networkAlerts->where('status', 'open')->count() : 0 }}</h3>
                    <small class="text-muted">Alertas Activas</small>
                </div>
                <hr>
                <div class="text-center">
                    <h3 class="mb-0">{{ $node->total_capacity - $node->used_capacity }}</h3>
                    <small class="text-muted">Capacidad Disponible</small>
                </div>
            </div>
        </div>

        @if($node->networkAlerts && $node->networkAlerts->where('status', 'open')->count() > 0)
        <div class="card mt-3">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Alertas Recientes</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach($node->networkAlerts->where('status', 'open')->take(5) as $alert)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $alert->alert_type }}</h6>
                                <small class="text-muted">{{ $alert->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="badge bg-{{ $alert->severity === 'critical' ? 'danger' : ($alert->severity === 'high' ? 'warning' : 'info') }}">
                                {{ ucfirst($alert->severity) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
