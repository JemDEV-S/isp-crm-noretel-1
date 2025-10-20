@extends('inventory::layouts.master')

@section('content')
<div class="container">
    <h1>Detalle del Equipo</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $equipment->equipment_type }} - {{ $equipment->model }}</h5>

            <div class="row">
                <div class="col-md-6">
                    <p><strong>Estado:</strong> {{ $equipment->status }}</p>
                    <p><strong>Stock Actual:</strong> {{ $equipment->current_stock }}</p>
                    <p><strong>Stock Mínimo:</strong> {{ $equipment->minimum_stock }}</p>
                    <p><strong>Ubicación:</strong> {{ $equipment->location }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Creado:</strong> {{ $equipment->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Actualizado:</strong> {{ $equipment->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <hr>

            <h6>Mantenimientos</h6>
            @if($equipment->maintenances->count() > 0)
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Fecha Programada</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipment->maintenances as $maintenance)
                        <tr>
                            <td>{{ $maintenance->maintenanceType->name }}</td>
                            <td>{{ $maintenance->scheduled_date->format('d/m/Y') }}</td>
                            <td>{{ $maintenance->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No hay mantenimientos registrados</p>
            @endif
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('inventory.equipment.index') }}" class="btn btn-secondary">Volver</a>
        <a href="{{ route('inventory.equipment.edit', $equipment->id) }}" class="btn btn-warning">Editar</a>
    </div>
</div>
@endsection
