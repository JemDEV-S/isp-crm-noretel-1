@extends('core::layouts.master')

@section('title', 'Detalles del Equipamiento')
@section('page-title', 'Detalles del Equipamiento de Red')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-network-wired"></i> {{ $equipment->model }}</h5>
                <div>
                    <a href="{{ route('network-infrastructure.equipment.edit', $equipment->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('network-infrastructure.equipment.index') }}" class="btn btn-secondary btn-sm">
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
                                <td>{{ $equipment->id }}</td>
                            </tr>
                            <tr>
                                <th>Tipo:</th>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst($equipment->type) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Modelo:</th>
                                <td>{{ $equipment->model }}</td>
                            </tr>
                            <tr>
                                <th>Firmware:</th>
                                <td>{{ $equipment->firmware_version ?? 'No especificado' }}</td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>
                                    <span class="badge bg-{{ $equipment->status === 'active' ? 'success' : ($equipment->status === 'maintenance' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($equipment->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-muted">Información de Red</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Dirección IP:</th>
                                <td><code>{{ $equipment->ip }}</code></td>
                            </tr>
                            <tr>
                                <th>Dirección MAC:</th>
                                <td><code>{{ $equipment->mac_address ?? 'No especificada' }}</code></td>
                            </tr>
                            <tr>
                                <th>Nodo:</th>
                                <td>
                                    @if($equipment->node)
                                        <a href="{{ route('network-infrastructure.nodes.show', $equipment->node->id) }}">
                                            {{ $equipment->node->name }}
                                        </a>
                                    @else
                                        No asignado
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Ubicación:</th>
                                <td>{{ $equipment->node ? $equipment->node->location : 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Utilización de Puertos</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Puertos en uso: {{ $equipment->used_ports }} / {{ $equipment->total_ports }}</span>
                            <span>{{ $equipment->total_ports > 0 ? round(($equipment->used_ports / $equipment->total_ports) * 100, 2) : 0 }}%</span>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-{{ $equipment->total_ports > 0 && ($equipment->used_ports / $equipment->total_ports) > 0.8 ? 'danger' : (($equipment->used_ports / $equipment->total_ports) > 0.6 ? 'warning' : 'success') }}"
                                 role="progressbar"
                                 style="width: {{ $equipment->total_ports > 0 ? ($equipment->used_ports / $equipment->total_ports) * 100 : 0 }}%">
                                {{ $equipment->used_ports }} / {{ $equipment->total_ports }}
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Puertos Disponibles: {{ $equipment->total_ports - $equipment->used_ports }}</small>
                        </div>
                    </div>
                </div>

                @if($equipment->configuration)
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-muted">Configuración</h6>
                        <div class="alert alert-light">
                            <pre class="mb-0">{{ $equipment->configuration }}</pre>
                        </div>
                    </div>
                </div>
                @endif

                <hr>

                <div class="row">
                    <div class="col-12">
                        <h6 class="text-muted">Mantenimiento</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="30%">Último Mantenimiento:</th>
                                <td>{{ $equipment->last_maintenance ? $equipment->last_maintenance->format('d/m/Y') : 'Sin registros' }}</td>
                            </tr>
                            <tr>
                                <th>Creado:</th>
                                <td>{{ $equipment->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <th>Última Actualización:</th>
                                <td>{{ $equipment->updated_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if($equipment->networkAlerts && $equipment->networkAlerts->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Historial de Alertas</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Severidad</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($equipment->networkAlerts->sortByDesc('created_at')->take(10) as $alert)
                            <tr>
                                <td>{{ ucfirst($alert->alert_type) }}</td>
                                <td>
                                    <span class="badge bg-{{ $alert->severity === 'critical' ? 'danger' : ($alert->severity === 'high' ? 'warning' : 'info') }}">
                                        {{ ucfirst($alert->severity) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($alert->description, 50) }}</td>
                                <td>
                                    <span class="badge bg-{{ $alert->status === 'open' ? 'danger' : ($alert->status === 'acknowledged' ? 'warning' : 'success') }}">
                                        {{ ucfirst($alert->status) }}
                                    </span>
                                </td>
                                <td>{{ $alert->created_at->format('d/m/Y H:i') }}</td>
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
                    <h3 class="mb-0">{{ $equipment->total_ports - $equipment->used_ports }}</h3>
                    <small class="text-muted">Puertos Disponibles</small>
                </div>
                <hr>
                <div class="text-center mb-3">
                    <h3 class="mb-0">{{ $equipment->networkAlerts ? $equipment->networkAlerts->where('status', 'open')->count() : 0 }}</h3>
                    <small class="text-muted">Alertas Activas</small>
                </div>
                <hr>
                <div class="text-center">
                    <h3 class="mb-0">
                        {{ $equipment->total_ports > 0 ? round(($equipment->used_ports / $equipment->total_ports) * 100) : 0 }}%
                    </h3>
                    <small class="text-muted">Utilización</small>
                </div>
            </div>
        </div>

        @if($equipment->node)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-server"></i> Nodo Asociado</h5>
            </div>
            <div class="card-body">
                <h6 class="card-title">{{ $equipment->node->name }}</h6>
                <p class="card-text">
                    <small class="text-muted">
                        <i class="fas fa-map-marker-alt"></i> {{ $equipment->node->location }}
                    </small>
                </p>
                <p class="card-text">
                    <span class="badge bg-{{ $equipment->node->status === 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($equipment->node->status) }}
                    </span>
                    <span class="badge bg-primary">{{ ucfirst($equipment->node->node_type) }}</span>
                </p>
                <a href="{{ route('network-infrastructure.nodes.show', $equipment->node->id) }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-eye"></i> Ver Nodo
                </a>
            </div>
        </div>
        @endif

        @if($equipment->last_maintenance)
        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-tools"></i> Mantenimiento</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Último mantenimiento:</strong></p>
                <p class="text-muted">{{ $equipment->last_maintenance->format('d/m/Y') }}</p>
                <p class="mb-0">
                    <small class="text-muted">
                        Hace {{ $equipment->last_maintenance->diffForHumans() }}
                    </small>
                </p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
