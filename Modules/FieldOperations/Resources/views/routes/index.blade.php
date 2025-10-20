@extends('core::layouts.master')

@section('title', 'Rutas')
@section('page-title', 'Gestión de Rutas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-map-marked-alt"></i> Lista de Rutas</h5>
                    <a href="{{ route('field-operations.routes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Ruta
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
                                <th>Zona</th>
                                <th>Orden</th>
                                <th>Estado</th>
                                <th>Instalaciones</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($routes as $route)
                            <tr>
                                <td>#{{ $route->id }}</td>
                                <td>{{ $route->date->format('d/m/Y') }}</td>
                                <td><span class="badge bg-info">{{ $route->zone }}</span></td>
                                <td>{{ $route->order }}</td>
                                <td>
                                    @if($route->status == 'pending')
                                        <span class="badge bg-warning">Pendiente</span>
                                    @elseif($route->status == 'in_progress')
                                        <span class="badge bg-primary">En Progreso</span>
                                    @elseif($route->status == 'completed')
                                        <span class="badge bg-success">Completada</span>
                                    @else
                                        <span class="badge bg-danger">Cancelada</span>
                                    @endif
                                </td>
                                <td>{{ $route->installations_count ?? 0 }}</td>
                                <td>
                                    <div class="action-btn-group">
                                        <a href="{{ route('field-operations.routes.show', $route->id) }}" class="action-btn" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('field-operations.routes.edit', $route->id) }}" class="action-btn" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('field-operations.routes.destroy', $route->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar esta ruta?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay rutas registradas</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(isset($routes) && method_exists($routes, 'links'))
                <div class="mt-3">
                    {{ $routes->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
