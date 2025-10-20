@extends('core::layouts.master')

@section('title', 'Detalles de la Alerta')
@section('page-title', 'Detalles de la Alerta')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-{{ $alert->severity === 'critical' ? 'danger' : ($alert->severity === 'high' ? 'warning' : 'info') }} text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle"></i> Alerta #{{ $alert->id }} - {{ ucfirst($alert->alert_type) }}
                </h5>
                <span class="badge bg-dark">{{ ucfirst($alert->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Información de la Alerta</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Tipo:</th>
                                <td>{{ ucfirst($alert->alert_type) }}</td>
                            </tr>
                            <tr>
                                <th>Severidad:</th>
                                <td>
                                    <span class="badge bg-{{ $alert->severity === 'critical' ? 'danger' : ($alert->severity === 'high' ? 'warning' : ($alert->severity === 'medium' ? 'info' : 'secondary')) }}">
                                        {{ strtoupper($alert->severity) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>
                                    <span class="badge bg-{{ $alert->status === 'open' ? 'danger' : ($alert->status === 'acknowledged' ? 'warning' : ($alert->status === 'resolved' ? 'success' : 'secondary')) }}">
                                        {{ ucfirst($alert->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Fecha de Creación:</th>
                                <td>{{ $alert->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Recursos Afectados</h6>
                        <table class="table table-sm">
                            @if($alert->node)
                            <tr>
                                <th width="40%">Nodo:</th>
                                <td>
                                    <a href="{{ route('network-infrastructure.nodes.show', $alert->node->id) }}">
                                        {{ $alert->node->name }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Ubicación:</th>
                                <td>{{ $alert->node->location }}</td>
                            </tr>
                            @endif

                            @if($alert->networkEquipment)
                            <tr>
                                <th>Equipamiento:</th>
                                <td>
                                    <a href="{{ route('network-infrastructure.equipment.show', $alert->networkEquipment->id) }}">
                                        {{ $alert->networkEquipment->model }} ({{ $alert->networkEquipment->type }})
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>IP:</th>
                                <td><code>{{ $alert->networkEquipment->ip }}</code></td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-muted">Descripción</h6>
                        <div class="alert alert-light">
                            <p class="mb-0">{{ $alert->description }}</p>
                        </div>
                    </div>
                </div>

                @if($alert->resolution_notes)
                <hr>
                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-muted">Notas de Resolución</h6>
                        <div class="alert alert-success">
                            <p class="mb-0">{{ $alert->resolution_notes }}</p>
                        </div>
                    </div>
                </div>
                @endif

                @if($alert->acknowledged_at || $alert->resolved_at || $alert->closed_at)
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-muted">Timeline de la Alerta</h6>
                        <div class="timeline">
                            <div class="timeline-item">
                                <i class="fas fa-circle text-danger"></i>
                                <span><strong>Creada:</strong> {{ $alert->created_at->format('d/m/Y H:i:s') }}</span>
                            </div>

                            @if($alert->acknowledged_at)
                            <div class="timeline-item">
                                <i class="fas fa-circle text-warning"></i>
                                <span><strong>Reconocida:</strong> {{ $alert->acknowledged_at->format('d/m/Y H:i:s') }}</span>
                                @if($alert->acknowledged_by)
                                <small class="text-muted">(por Usuario #{{ $alert->acknowledged_by }})</small>
                                @endif
                            </div>
                            @endif

                            @if($alert->resolved_at)
                            <div class="timeline-item">
                                <i class="fas fa-circle text-info"></i>
                                <span><strong>Resuelta:</strong> {{ $alert->resolved_at->format('d/m/Y H:i:s') }}</span>
                                @if($alert->resolved_by)
                                <small class="text-muted">(por Usuario #{{ $alert->resolved_by }})</small>
                                @endif
                            </div>
                            @endif

                            @if($alert->closed_at)
                            <div class="timeline-item">
                                <i class="fas fa-circle text-success"></i>
                                <span><strong>Cerrada:</strong> {{ $alert->closed_at->format('d/m/Y H:i:s') }}</span>
                                @if($alert->closed_by)
                                <small class="text-muted">(por Usuario #{{ $alert->closed_by }})</small>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('network-infrastructure.alerts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <div>
                        @if($alert->status === 'open')
                        <form action="{{ route('network-infrastructure.alerts.acknowledge', $alert->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-check"></i> Reconocer
                            </button>
                        </form>
                        @endif

                        @if($alert->status === 'open' || $alert->status === 'acknowledged')
                        <form action="{{ route('network-infrastructure.alerts.resolve', $alert->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-wrench"></i> Resolver
                            </button>
                        </form>
                        @endif

                        @if($alert->status === 'resolved')
                        <form action="{{ route('network-infrastructure.alerts.close', $alert->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-times-circle"></i> Cerrar
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Resumen</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Tiempo Transcurrido</small>
                    <h6>{{ $alert->created_at->diffForHumans() }}</h6>
                </div>

                @if($alert->acknowledged_at)
                <div class="mb-3">
                    <small class="text-muted">Tiempo hasta Reconocimiento</small>
                    <h6>{{ $alert->created_at->diffForHumans($alert->acknowledged_at, true) }}</h6>
                </div>
                @endif

                @if($alert->resolved_at)
                <div class="mb-3">
                    <small class="text-muted">Tiempo de Resolución</small>
                    <h6>{{ $alert->created_at->diffForHumans($alert->resolved_at, true) }}</h6>
                </div>
                @endif

                @if($alert->closed_at)
                <div class="mb-3">
                    <small class="text-muted">Tiempo Total</small>
                    <h6>{{ $alert->created_at->diffForHumans($alert->closed_at, true) }}</h6>
                </div>
                @endif
            </div>
        </div>

        @if($alert->node && $alert->node->networkAlerts)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history"></i> Alertas Relacionadas</h5>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <small class="text-muted">Alertas en este nodo en las últimas 24h:</small>
                </p>
                <h4>{{ $alert->node->networkAlerts->where('created_at', '>=', now()->subDay())->count() }}</h4>

                <p class="mb-2 mt-3">
                    <small class="text-muted">Alertas abiertas en este nodo:</small>
                </p>
                <h4>{{ $alert->node->networkAlerts->where('status', 'open')->count() }}</h4>
            </div>
        </div>
        @endif

        <div class="card mt-3 bg-light">
            <div class="card-body">
                <h6 class="card-title">Guía de Severidad</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <span class="badge bg-danger">CRITICAL</span>
                        <small class="text-muted d-block">Requiere atención inmediata</small>
                    </li>
                    <li class="mb-2">
                        <span class="badge bg-warning">HIGH</span>
                        <small class="text-muted d-block">Requiere atención pronto</small>
                    </li>
                    <li class="mb-2">
                        <span class="badge bg-info">MEDIUM</span>
                        <small class="text-muted d-block">Monitorear</small>
                    </li>
                    <li>
                        <span class="badge bg-secondary">LOW</span>
                        <small class="text-muted d-block">Informativo</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 20px;
    }
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    .timeline-item i {
        position: absolute;
        left: -30px;
        top: 5px;
    }
    .timeline-item:before {
        content: '';
        position: absolute;
        left: -26px;
        top: 15px;
        width: 2px;
        height: 100%;
        background-color: #dee2e6;
    }
    .timeline-item:last-child:before {
        display: none;
    }
</style>
@endpush
@endsection
