@extends('core::layouts.master')

@section('title', 'Editar Instalación')
@section('page-title', 'Editar Instalación #' . $installation->id)

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tools"></i> Editar Instalación</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('field-operations.installations.update', $installation->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="contract_id" class="form-label">Contrato <span class="text-danger">*</span></label>
                        <select class="form-select @error('contract_id') is-invalid @enderror" id="contract_id" name="contract_id" required>
                            <option value="">Seleccione un contrato</option>
                            @foreach($contracts as $contract)
                            <option value="{{ $contract->id }}" {{ old('contract_id', $installation->contract_id) == $contract->id ? 'selected' : '' }}>
                                #{{ $contract->id }} - {{ $contract->customer->first_name ?? '' }} {{ $contract->customer->last_name ?? '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('contract_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="technician_id" class="form-label">Técnico <span class="text-danger">*</span></label>
                            <select class="form-select @error('technician_id') is-invalid @enderror" id="technician_id" name="technician_id" required>
                                <option value="">Seleccione un técnico</option>
                                @foreach($technicians as $technician)
                                <option value="{{ $technician->id }}" {{ old('technician_id', $installation->technician_id) == $technician->id ? 'selected' : '' }}>
                                    {{ $technician->first_name }} {{ $technician->last_name }}
                                </option>
                                @endforeach
                            </select>
                            @error('technician_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="route_id" class="form-label">Ruta (Opcional)</label>
                            <select class="form-select @error('route_id') is-invalid @enderror" id="route_id" name="route_id">
                                <option value="">Sin ruta asignada</option>
                                @foreach($routes as $route)
                                <option value="{{ $route->id }}" {{ old('route_id', $installation->route_id) == $route->id ? 'selected' : '' }}>
                                    {{ $route->zone }} - {{ $route->date->format('d/m/Y') }}
                                </option>
                                @endforeach
                            </select>
                            @error('route_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="scheduled_date" class="form-label">Fecha Programada <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('scheduled_date') is-invalid @enderror"
                                   id="scheduled_date" name="scheduled_date" value="{{ old('scheduled_date', $installation->scheduled_date->format('Y-m-d\TH:i')) }}" required>
                            @error('scheduled_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Estado</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="scheduled" {{ old('status', $installation->status) == 'scheduled' ? 'selected' : '' }}>Programada</option>
                                <option value="in_progress" {{ old('status', $installation->status) == 'in_progress' ? 'selected' : '' }}>En Progreso</option>
                                <option value="completed" {{ old('status', $installation->status) == 'completed' ? 'selected' : '' }}>Completada</option>
                                <option value="cancelled" {{ old('status', $installation->status) == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                                <option value="rescheduled" {{ old('status', $installation->status) == 'rescheduled' ? 'selected' : '' }}>Reprogramada</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $installation->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('field-operations.installations.index') }}" class="btn btn-secondary">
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
