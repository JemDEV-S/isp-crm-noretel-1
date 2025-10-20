@extends('inventory::layouts.master')

@section('content')
<div class="container">
    <h1>Gestión de Materiales</h1>

    <div class="mb-3">
        <a href="{{ route('inventory.materials.create') }}" class="btn btn-primary">Nuevo Material</a>
        <a href="{{ route('inventory.materials.low-stock') }}" class="btn btn-warning">Stock Bajo</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Stock Actual</th>
                <th>Stock Mínimo</th>
                <th>Unidad</th>
                <th>Costo Unit.</th>
                <th>Valor Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materials as $material)
            <tr class="{{ $material->hasLowStock() ? 'table-warning' : '' }}">
                <td>{{ $material->id }}</td>
                <td>{{ $material->name }}</td>
                <td>{{ $material->type }}</td>
                <td>{{ $material->current_stock }}</td>
                <td>{{ $material->minimum_stock }}</td>
                <td>{{ $material->unit_of_measure }}</td>
                <td>${{ number_format($material->cost, 2) }}</td>
                <td>${{ number_format($material->total_value, 2) }}</td>
                <td>
                    <a href="{{ route('inventory.materials.show', $material->id) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('inventory.materials.edit', $material->id) }}" class="btn btn-sm btn-warning">Editar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
