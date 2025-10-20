@extends('core::layouts.master')

@section('title', 'Editar Nodo')
@section('page-title', 'Editar Nodo de Red')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit"></i> Editar Nodo: {{ $node->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('network-infrastructure.nodes.update', $node->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nombre del Nodo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $node->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="node_type" class="form-label">Tipo de Nodo <span class="text-danger">*</span></label>
                            <select class="form-select @error('node_type') is-invalid @enderror"
                                    id="node_type" name="node_type" required>
                                <option value="">Seleccione...</option>
                                <option value="core" {{ old('node_type', $node->node_type) == 'core' ? 'selected' : '' }}>Nodo Core</option>
                                <option value="distribution" {{ old('node_type', $node->node_type) == 'distribution' ? 'selected' : '' }}>Nodo de Distribución</option>
                                <option value="access" {{ old('node_type', $node->node_type) == 'access' ? 'selected' : '' }}>Nodo de Acceso</option>
                                <option value="edge" {{ old('node_type', $node->node_type) == 'edge' ? 'selected' : '' }}>Nodo Edge</option>
                            </select>
                            @error('node_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="location" class="form-label">Ubicación <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                   id="location" name="location" value="{{ old('location', $node->location) }}"
                                   placeholder="Ej: Calle 123, Ciudad" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="coordinates" class="form-label">Coordenadas GPS</label>
                            <input type="text" class="form-control @error('coordinates') is-invalid @enderror"
                                   id="coordinates" name="coordinates" value="{{ old('coordinates', $node->coordinates) }}"
                                   placeholder="Ej: 4.7110, -74.0721">
                            @error('coordinates')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Formato: latitud, longitud</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="total_capacity" class="form-label">Capacidad Total <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('total_capacity') is-invalid @enderror"
                                   id="total_capacity" name="total_capacity" value="{{ old('total_capacity', $node->total_capacity) }}"
                                   min="0" required>
                            @error('total_capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Número de conexiones totales</small>
                        </div>

                        <div class="col-md-4">
                            <label for="used_capacity" class="form-label">Capacidad Usada</label>
                            <input type="number" class="form-control @error('used_capacity') is-invalid @enderror"
                                   id="used_capacity" name="used_capacity" value="{{ old('used_capacity', $node->used_capacity) }}"
                                   min="0">
                            @error('used_capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label">Estado</label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                    id="status" name="status">
                                <option value="active" {{ old('status', $node->status) == 'active' ? 'selected' : '' }}>Activo</option>
                                <option value="inactive" {{ old('status', $node->status) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                                <option value="maintenance" {{ old('status', $node->status) == 'maintenance' ? 'selected' : '' }}>Mantenimiento</option>
                                <option value="failed" {{ old('status', $node->status) == 'failed' ? 'selected' : '' }}>Fallido</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="connection_type" class="form-label">Tipo de Conexión</label>
                            <select class="form-select @error('connection_type') is-invalid @enderror"
                                    id="connection_type" name="connection_type">
                                <option value="">Seleccione...</option>
                                <option value="fiber" {{ old('connection_type', $node->connection_type) == 'fiber' ? 'selected' : '' }}>Fibra Óptica</option>
                                <option value="wireless" {{ old('connection_type', $node->connection_type) == 'wireless' ? 'selected' : '' }}>Inalámbrico</option>
                                <option value="copper" {{ old('connection_type', $node->connection_type) == 'copper' ? 'selected' : '' }}>Cobre</option>
                                <option value="hybrid" {{ old('connection_type', $node->connection_type) == 'hybrid' ? 'selected' : '' }}>Híbrido</option>
                            </select>
                            @error('connection_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="technical_configuration" class="form-label">Configuración Técnica</label>
                            <textarea class="form-control @error('technical_configuration') is-invalid @enderror"
                                      id="technical_configuration" name="technical_configuration"
                                      rows="4">{{ old('technical_configuration', $node->technical_configuration) }}</textarea>
                            @error('technical_configuration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Detalles técnicos, configuraciones, notas, etc.</small>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('network-infrastructure.nodes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Nodo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
