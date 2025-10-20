@extends('core::layouts.master')

@section('title', 'Nodos de Red')
@section('page-title', 'Gestión de Nodos de Red')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-server"></i> Lista de Nodos</h5>
                <a href="{{ route('network-infrastructure.nodes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Nodo
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Ubicación</th>
                                <th>Tipo</th>
                                <th>Capacidad</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nodes as $node)
                            <tr>
                                <td>{{ $node->id }}</td>
                                <td>{{ $node->name }}</td>
                                <td>{{ $node->location }}</td>
                                <td>{{ $node->node_type }}</td>
                                <td>
                                    {{ $node->used_capacity }} / {{ $node->total_capacity }}
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: {{ ($node->used_capacity / $node->total_capacity) * 100 }}%">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $node->status === 'active' ? 'success' : ($node->status === 'maintenance' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($node->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('network-infrastructure.nodes.show', $node->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('network-infrastructure.nodes.edit', $node->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('network-infrastructure.nodes.destroy', $node->id) }}" method="POST" class="d-inline">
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
                                <td colspan="7" class="text-center">No hay nodos registrados</td>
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
