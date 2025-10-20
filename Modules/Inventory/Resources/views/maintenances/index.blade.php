@extends('inventory::layouts.master')

@section('content')
<div class="container">
    <h1>Gestión de Mantenimientos</h1>

    <div class="mb-3">
        <a href="{{ route('inventory.maintenances.create') }}" class="btn btn-primary">Nuevo Mantenimiento</a>
        <a href="{{ route('inventory.maintenances.overdue') }}" class="btn btn-danger">Vencidos</a>
        <a href="{{ route('inventory.maintenances.upcoming') }}" class="btn btn-warning">Próximos</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipo</th>
                <th>Tipo</th>
                <th>Fecha Programada</th>
                <th>Estado</th>
                <th>Observaciones</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($maintenances as $maintenance)
            <tr class="{{ $maintenance->isOverdue() ? 'table-danger' : '' }}">
                <td>{{ $maintenance->id }}</td>
                <td>{{ $maintenance->equipment->equipment_type }} - {{ $maintenance->equipment->model }}</td>
                <td>{{ $maintenance->maintenanceType->name }}</td>
                <td>{{ $maintenance->scheduled_date->format('d/m/Y H:i') }}</td>
                <td>
                    <span class="badge bg-{{ $maintenance->status == 'completado' ? 'success' : ($maintenance->status == 'programado' ? 'info' : 'warning') }}">
                        {{ $maintenance->status }}
                    </span>
                </td>
                <td>{{ Str::limit($maintenance->observations, 50) }}</td>
                <td>
                    <a href="{{ route('inventory.maintenances.show', $maintenance->id) }}" class="btn btn-sm btn-info">Ver</a>
                    @if($maintenance->status == 'programado')
                        <form action="{{ route('inventory.maintenances.start', $maintenance->id) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Iniciar</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
