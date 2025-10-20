@extends('core::layouts.master')

@section('title', 'Editar Ruta')
@section('page-title', 'Editar Ruta #' . $route->id)

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-map-marked-alt"></i> Editar Ruta</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('field-operations.routes.update', $route->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">Fecha <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror"
                                   id="date" name="date" value="{{ old('date', $route->date->format('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="zone" class="form-label">Zona <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('zone') is-invalid @enderror"
                                   id="zone" name="zone" value="{{ old('zone', $route->zone) }}" required>
                            @error('zone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="order" class="form-label">Orden <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror"
                                   id="order" name="order" value="{{ old('order', $route->order) }}" min="1" required>
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Estado</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="pending" {{ old('status', $route->status) == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="in_progress" {{ old('status', $route->status) == 'in_progress' ? 'selected' : '' }}>En Progreso</option>
                                <option value="completed" {{ old('status', $route->status) == 'completed' ? 'selected' : '' }}>Completada</option>
                                <option value="cancelled" {{ old('status', $route->status) == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="start_coordinates" class="form-label">Coordenadas de Inicio</label>
                        <input type="text" class="form-control @error('start_coordinates') is-invalid @enderror"
                               id="start_coordinates" name="start_coordinates" value="{{ old('start_coordinates', $route->start_coordinates) }}"
                               placeholder="Ej: -12.0464, -77.0428">
                        @error('start_coordinates')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="end_coordinates" class="form-label">Coordenadas de Fin</label>
                        <input type="text" class="form-control @error('end_coordinates') is-invalid @enderror"
                               id="end_coordinates" name="end_coordinates" value="{{ old('end_coordinates', $route->end_coordinates) }}"
                               placeholder="Ej: -12.0464, -77.0428">
                        @error('end_coordinates')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('field-operations.routes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
