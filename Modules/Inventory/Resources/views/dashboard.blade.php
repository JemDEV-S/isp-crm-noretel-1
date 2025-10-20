@extends('core::layouts.master')
@section('title', 'Inventario')
@section('page-title', 'Dashboard de Inventario')
@section('content')
<div class="container">

    <div class="row">
        <!-- Equipos -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Equipos</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalEquipment }}</h5>
                    <p class="card-text">Total de equipos</p>
                    <a href="{{ route('inventory.equipment.index') }}" class="btn btn-light btn-sm">Ver todos</a>
                </div>
            </div>
        </div>

        <!-- Materiales -->
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Materiales</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalMaterials }}</h5>
                    <p class="card-text">Total de materiales</p>
                    <a href="{{ route('inventory.materials.index') }}" class="btn btn-light btn-sm">Ver todos</a>
                </div>
            </div>
        </div>

        <!-- Stock Bajo -->
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Alertas de Stock</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $lowStockCount }}</h5>
                    <p class="card-text">Items con stock bajo</p>
                    <a href="{{ route('inventory.equipment.low-stock') }}" class="btn btn-light btn-sm">Ver alertas</a>
                </div>
            </div>
        </div>

        <!-- Mantenimientos Pendientes -->
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-header">Mantenimientos</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $overdueMaintenances }}</h5>
                    <p class="card-text">Vencidos</p>
                    <a href="{{ route('inventory.maintenances.overdue') }}" class="btn btn-light btn-sm">Ver todos</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Equipos con Stock Bajo -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Equipos con Stock Bajo</div>
                <div class="card-body">
                    @if($lowStockEquipment->count() > 0)
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Modelo</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockEquipment->take(5) as $equipment)
                                <tr>
                                    <td>{{ $equipment->equipment_type }}</td>
                                    <td>{{ $equipment->model }}</td>
                                    <td>{{ $equipment->current_stock }}/{{ $equipment->minimum_stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No hay equipos con stock bajo</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Próximos Mantenimientos -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Próximos Mantenimientos (7 días)</div>
                <div class="card-body">
                    @if($upcomingMaintenances->count() > 0)
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Equipo</th>
                                    <th>Tipo</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingMaintenances->take(5) as $maintenance)
                                <tr>
                                    <td>{{ $maintenance->equipment->model }}</td>
                                    <td>{{ $maintenance->maintenanceType->name }}</td>
                                    <td>{{ $maintenance->scheduled_date->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No hay mantenimientos próximos</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
