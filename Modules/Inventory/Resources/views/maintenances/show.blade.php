@extends('inventory::layouts.master')

@section('content')
<div class="container">
    <h1>Detalle del Mantenimiento</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $maintenance->maintenanceType->name }}</h5>

            <div class="row">
                <div class="col-md-6">
                    <p><strong>Equipo:</strong> {{ $maintenance->equipment->equipment_type }} - {{ $maintenance->equipment->model }}</p>
                    <p><strong>Fecha Programada:</strong> {{ $maintenance->scheduled_date->format('d/m/Y H:i') }}</p>
                    @if($maintenance->completed_date)
                        <p><strong>Fecha Completada:</strong> {{ $maintenance->completed_date->format('d/m/Y H:i') }}</p>
                    @endif
                    <p><strong>Estado:</strong>
                        <span class="badge bg-{{ $maintenance->status == 'completado' ? 'success' : ($maintenance->status == 'programado' ? 'info' : 'warning') }}">
                            {{ $maintenance->status }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tipo de Mantenimiento:</strong> {{ $maintenance->maintenanceType->name }}</p>
                    <p><strong>Frecuencia:</strong> Cada {{ $maintenance->maintenanceType->frequency }} días</p>
                    @if($maintenance->isOverdue())
                        <div class="alert alert-danger">
                            Este mantenimiento está vencido
                        </div>
                    @endif
                </div>
            </div>

            <hr>

            <h6>Observaciones</h6>
            <p>{{ $maintenance->observations ?? 'Sin observaciones' }}</p>

            @if($maintenance->result)
                <h6>Resultado</h6>
                <p>{{ $maintenance->result }}</p>
            @endif

            @if($maintenance->maintenanceType->checklist)
                <h6>Lista de Verificación</h6>
                <ul>
                    @foreach($maintenance->maintenanceType->checklist as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('inventory.maintenances.index') }}" class="btn btn-secondary">Volver</a>

        @if($maintenance->status == 'programado')
            <form action="{{ route('inventory.maintenances.start', $maintenance->id) }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-success">Iniciar Mantenimiento</button>
            </form>
        @endif
    </div>
</div>
@endsection
