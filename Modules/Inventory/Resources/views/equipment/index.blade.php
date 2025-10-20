@extends('inventory::layouts.master')

@section('content')
<div class="container">
    <h1>Gestión de Equipos</h1>

    <div class="mb-3">
        <a href="{{ route('inventory.equipment.create') }}" class="btn btn-primary">Nuevo Equipo</a>
        <a href="{{ route('inventory.equipment.low-stock') }}" class="btn btn-warning">Stock Bajo</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Modelo</th>
                <th>Estado</th>
                <th>Stock Actual</th>
                <th>Stock Mínimo</th>
                <th>Ubicación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipment as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->equipment_type }}</td>
                <td>{{ $item->model }}</td>
                <td>
                    <span class="badge bg-{{ $item->status == 'disponible' ? 'success' : 'warning' }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td>{{ $item->current_stock }}</td>
                <td>{{ $item->minimum_stock }}</td>
                <td>{{ $item->location }}</td>
                <td>
                    <a href="{{ route('inventory.equipment.show', $item->id) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('inventory.equipment.edit', $item->id) }}" class="btn btn-sm btn-warning">Editar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
