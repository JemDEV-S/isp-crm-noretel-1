@extends('core::layouts.master')

@section('title', 'Alertas de Red')
@section('page-title', 'Centro de Alertas de Red')

@section('content')
<div class="row mb-3">
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5>Críticas</h5>
                <h2>{{ $alertsBySeverity['critical'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5>Altas</h5>
                <h2>{{ $alertsBySeverity['high'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5>Medias</h5>
                <h2>{{ $alertsBySeverity['medium'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5>Bajas</h5>
                <h2>{{ $alertsBySeverity['low'] ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Lista de Alertas</h5>
                <div>
                    <a href="{{ route('network-infrastructure.alerts.index', ['status' => 'open']) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-folder-open"></i> Abiertas
                    </a>
                    <a href="{{ route('network-infrastructure.alerts.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-list"></i> Todas
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Severidad</th>
                                <th>Descripción</th>
                                <th>Nodo/Equipo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alerts as $alert)
                            <tr>
                                <td>{{ $alert->id }}</td>
                                <td>{{ $alert->alert_date->format('d/m/Y H:i') }}</td>
                                <td>{{ $alert->alert_type }}</td>
                                <td>
                                    <span class="badge bg-{{ $alert->severity === 'critical' ? 'danger' : ($alert->severity === 'high' ? 'warning' : ($alert->severity === 'medium' ? 'info' : 'secondary')) }}">
                                        {{ ucfirst($alert->severity) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($alert->description, 50) }}</td>
                                <td>
                                    @if($alert->node)
                                        {{ $alert->node->name }}
                                    @elseif($alert->networkEquipment)
                                        {{ $alert->networkEquipment->model }}
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $alert->status === 'open' ? 'danger' : ($alert->status === 'acknowledged' ? 'warning' : 'success') }}">
                                        {{ ucfirst($alert->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('network-infrastructure.alerts.show', $alert->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($alert->status === 'open')
                                    <form action="{{ route('network-infrastructure.alerts.acknowledge', $alert->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-warning" title="Reconocer">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @if($alert->status === 'acknowledged')
                                    <form action="{{ route('network-infrastructure.alerts.resolve', $alert->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" title="Resolver">
                                            <i class="fas fa-check-double"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No hay alertas registradas</td>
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
