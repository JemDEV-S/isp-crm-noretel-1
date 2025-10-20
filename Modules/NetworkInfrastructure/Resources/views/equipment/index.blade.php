@extends('core::layouts.master')

@section('title', 'Equipos de Red')
@section('page-title', 'Gestión de Equipos de Red')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-network-wired"></i> Lista de Equipos</h5>
                <a href="{{ route('network-infrastructure.equipment.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Equipo
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nodo</th>
                                <th>Tipo</th>
                                <th>Modelo</th>
                                <th>IP</th>
                                <th>Puertos</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($equipment as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->node->name }}</td>
                                <td>{{ $item->type }}</td>
                                <td>{{ $item->model }}</td>
                                <td>{{ $item->ip }}</td>
                                <td>{{ $item->used_ports }} / {{ $item->total_ports }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->status === 'active' ? 'success' : ($item->status === 'maintenance' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('network-infrastructure.equipment.show', $item->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('network-infrastructure.equipment.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('network-infrastructure.equipment.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No hay equipos registrados</td>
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
