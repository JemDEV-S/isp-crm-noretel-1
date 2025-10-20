@extends('core::layouts.master')

@section('title', 'Dashboard de Infraestructura')
@section('page-title', 'Dashboard de Infraestructura de Red')

@section('content')
<!-- Tarjetas de Resumen -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Nodos Totales
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $totalNodes }}</div>
                        <small class="text-muted">{{ $activeNodes }} activos</small>
                    </div>
                    <div class="text-primary" style="font-size: 2.5rem;">
                        <i class="fas fa-server"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Equipos Activos
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $activeEquipment }}</div>
                        <small class="text-muted">de {{ $totalEquipment }} totales</small>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem;">
                        <i class="fas fa-network-wired"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Alertas Activas
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $openAlerts }}</div>
                        <small class="text-muted">{{ $criticalAlerts }} críticas</small>
                    </div>
                    <div class="text-warning" style="font-size: 2.5rem;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="flex-grow-1">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Capacidad Promedio
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $averageCapacity }}%</div>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-info" role="progressbar"
                                 style="width: {{ $averageCapacity }}%"
                                 aria-valuenow="{{ $averageCapacity }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    <div class="text-info ms-3" style="font-size: 2.5rem;">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráficos y Estadísticas -->
<div class="row">
    <!-- Distribución de Nodos por Tipo -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-chart-pie"></i> Distribución de Nodos
                </h6>
            </div>
            <div class="card-body">
                <canvas id="nodesChart" width="100" height="100"></canvas>
                <hr>
                <div class="mt-3">
                    @if(isset($nodesByType))
                        @foreach($nodesByType as $type => $count)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ ucfirst($type) }}</span>
                            <strong>{{ $count }}</strong>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Distribución de Equipos por Tipo -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-success text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-chart-bar"></i> Equipos por Tipo
                </h6>
            </div>
            <div class="card-body">
                <canvas id="equipmentChart" width="100" height="100"></canvas>
                <hr>
                <div class="mt-3">
                    @if(isset($equipmentByType))
                        @foreach($equipmentByType as $type => $count)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ ucfirst($type) }}</span>
                            <strong>{{ $count }}</strong>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Estado de Alertas -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header bg-warning text-dark">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-exclamation-circle"></i> Alertas por Severidad
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-danger">CRÍTICAS</span>
                        <h4 class="mb-0">{{ $criticalAlerts }}</h4>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-danger" style="width: {{ $totalAlerts > 0 ? ($criticalAlerts / $totalAlerts) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-warning">ALTAS</span>
                        <h4 class="mb-0">{{ $highAlerts }}</h4>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" style="width: {{ $totalAlerts > 0 ? ($highAlerts / $totalAlerts) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-info">MEDIAS</span>
                        <h4 class="mb-0">{{ $mediumAlerts }}</h4>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-info" style="width: {{ $totalAlerts > 0 ? ($mediumAlerts / $totalAlerts) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-secondary">BAJAS</span>
                        <h4 class="mb-0">{{ $lowAlerts }}</h4>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-secondary" style="width: {{ $totalAlerts > 0 ? ($lowAlerts / $totalAlerts) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alertas Recientes y Nodos -->
<div class="row">
    <!-- Alertas Recientes -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bell"></i> Alertas Recientes
                </h6>
                <a href="{{ route('network-infrastructure.alerts.index') }}" class="btn btn-sm btn-primary">
                    Ver Todas
                </a>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($recentAlerts as $alert)
                    <a href="{{ route('network-infrastructure.alerts.show', $alert->id) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <div>
                                <span class="badge bg-{{ $alert->severity === 'critical' ? 'danger' : ($alert->severity === 'high' ? 'warning' : ($alert->severity === 'medium' ? 'info' : 'secondary')) }}">
                                    {{ strtoupper($alert->severity) }}
                                </span>
                                <strong>{{ ucfirst($alert->alert_type) }}</strong>
                            </div>
                            <small class="text-muted">{{ $alert->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1 mt-2 text-muted">{{ Str::limit($alert->description, 80) }}</p>
                        @if($alert->node)
                        <small class="text-muted">
                            <i class="fas fa-server"></i> {{ $alert->node->name }}
                        </small>
                        @endif
                    </a>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-check-circle fa-3x mb-3"></i>
                        <p>No hay alertas recientes</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Nodos con Mayor Capacidad Usada -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-server"></i> Nodos - Capacidad
                </h6>
                <a href="{{ route('network-infrastructure.nodes.index') }}" class="btn btn-sm btn-primary">
                    Ver Todos
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Nodo</th>
                                <th>Tipo</th>
                                <th>Capacidad</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nodes as $node)
                            <tr>
                                <td>
                                    <a href="{{ route('network-infrastructure.nodes.show', $node->id) }}">
                                        {{ $node->name }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($node->node_type) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <small class="me-2">{{ round(($node->used_capacity / $node->total_capacity) * 100) }}%</small>
                                        <div class="progress flex-grow-1" style="height: 20px;">
                                            <div class="progress-bar bg-{{ ($node->used_capacity / $node->total_capacity) > 0.8 ? 'danger' : (($node->used_capacity / $node->total_capacity) > 0.6 ? 'warning' : 'success') }}"
                                                 role="progressbar"
                                                 style="width: {{ ($node->used_capacity / $node->total_capacity) * 100 }}%">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $node->status === 'active' ? 'success' : ($node->status === 'maintenance' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($node->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No hay nodos registrados</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Gráfico de Nodos por Tipo
@if(isset($nodesByType) && count($nodesByType) > 0)
const nodesCtx = document.getElementById('nodesChart').getContext('2d');
const nodesChart = new Chart(nodesCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_map('ucfirst', array_keys($nodesByType))) !!},
        datasets: [{
            data: {!! json_encode(array_values($nodesByType)) !!},
            backgroundColor: [
                '#4e73df',
                '#1cc88a',
                '#36b9cc',
                '#f6c23e',
                '#e74a3b'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'bottom'
            }
        }
    }
});
@endif

// Gráfico de Equipos por Tipo
@if(isset($equipmentByType) && count($equipmentByType) > 0)
const equipmentCtx = document.getElementById('equipmentChart').getContext('2d');
const equipmentChart = new Chart(equipmentCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_map('ucfirst', array_keys($equipmentByType))) !!},
        datasets: [{
            label: 'Cantidad',
            data: {!! json_encode(array_values($equipmentByType)) !!},
            backgroundColor: '#1cc88a',
            borderColor: '#1cc88a',
            borderWidth: 1
        }]
    },
    options: {
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
@endif
</script>
@endpush

@push('styles')
<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
</style>
@endpush
