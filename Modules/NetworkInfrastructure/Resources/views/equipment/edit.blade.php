@extends('core::layouts.master')

@section('title', 'Editar Equipamiento')
@section('page-title', 'Editar Equipamiento de Red')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit"></i> Editar Equipamiento: {{ $equipment->model }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('network-infrastructure.equipment.update', $equipment->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="node_id" class="form-label">Nodo <span class="text-danger">*</span></label>
                            <select class="form-select @error('node_id') is-invalid @enderror"
                                    id="node_id" name="node_id" required>
                                <option value="">Seleccione un nodo...</option>
                                @foreach(\Modules\NetworkInfrastructure\Entities\Node::where('status', 'active')->get() as $node)
                                    <option value="{{ $node->id }}" {{ old('node_id', $equipment->node_id) == $node->id ? 'selected' : '' }}>
                                        {{ $node->name }} - {{ $node->location }}
                                    </option>
                                @endforeach
                            </select>
                            @error('node_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="type" class="form-label">Tipo de Equipamiento <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror"
                                    id="type" name="type" required>
                                <option value="">Seleccione...</option>
                                <option value="router" {{ old('type', $equipment->type) == 'router' ? 'selected' : '' }}>Router</option>
                                <option value="switch" {{ old('type', $equipment->type) == 'switch' ? 'selected' : '' }}>Switch</option>
                                <option value="antenna" {{ old('type', $equipment->type) == 'antenna' ? 'selected' : '' }}>Antena</option>
                                <option value="olt" {{ old('type', $equipment->type) == 'olt' ? 'selected' : '' }}>OLT</option>
                                <option value="ont" {{ old('type', $equipment->type) == 'ont' ? 'selected' : '' }}>ONT</option>
                                <option value="access_point" {{ old('type', $equipment->type) == 'access_point' ? 'selected' : '' }}>Access Point</option>
                                <option value="firewall" {{ old('type', $equipment->type) == 'firewall' ? 'selected' : '' }}>Firewall</option>
                                <option value="other" {{ old('type', $equipment->type) == 'other' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="model" class="form-label">Modelo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror"
                                   id="model" name="model" value="{{ old('model', $equipment->model) }}"
                                   placeholder="Ej: Cisco ASR 1000" required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="firmware_version" class="form-label">Versión de Firmware</label>
                            <input type="text" class="form-control @error('firmware_version') is-invalid @enderror"
                                   id="firmware_version" name="firmware_version" value="{{ old('firmware_version', $equipment->firmware_version) }}"
                                   placeholder="Ej: v2.5.1">
                            @error('firmware_version')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="ip" class="form-label">Dirección IP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ip') is-invalid @enderror"
                                   id="ip" name="ip" value="{{ old('ip', $equipment->ip) }}"
                                   placeholder="Ej: 192.168.1.1" required>
                            @error('ip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="mac_address" class="form-label">Dirección MAC</label>
                            <input type="text" class="form-control @error('mac_address') is-invalid @enderror"
                                   id="mac_address" name="mac_address" value="{{ old('mac_address', $equipment->mac_address) }}"
                                   placeholder="Ej: 00:1A:2B:3C:4D:5E">
                            @error('mac_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="total_ports" class="form-label">Puertos Totales <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('total_ports') is-invalid @enderror"
                                   id="total_ports" name="total_ports" value="{{ old('total_ports', $equipment->total_ports) }}"
                                   min="0" required>
                            @error('total_ports')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="used_ports" class="form-label">Puertos Usados</label>
                            <input type="number" class="form-control @error('used_ports') is-invalid @enderror"
                                   id="used_ports" name="used_ports" value="{{ old('used_ports', $equipment->used_ports) }}"
                                   min="0">
                            @error('used_ports')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label">Estado</label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                    id="status" name="status">
                                <option value="active" {{ old('status', $equipment->status) == 'active' ? 'selected' : '' }}>Activo</option>
                                <option value="inactive" {{ old('status', $equipment->status) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                                <option value="maintenance" {{ old('status', $equipment->status) == 'maintenance' ? 'selected' : '' }}>Mantenimiento</option>
                                <option value="failed" {{ old('status', $equipment->status) == 'failed' ? 'selected' : '' }}>Fallido</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="last_maintenance" class="form-label">Último Mantenimiento</label>
                            <input type="date" class="form-control @error('last_maintenance') is-invalid @enderror"
                                   id="last_maintenance" name="last_maintenance"
                                   value="{{ old('last_maintenance', $equipment->last_maintenance ? $equipment->last_maintenance->format('Y-m-d') : '') }}">
                            @error('last_maintenance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="configuration" class="form-label">Configuración</label>
                            <textarea class="form-control @error('configuration') is-invalid @enderror"
                                      id="configuration" name="configuration"
                                      rows="5">{{ old('configuration', $equipment->configuration) }}</textarea>
                            @error('configuration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Configuración del equipo, parámetros, notas técnicas, etc.</small>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('network-infrastructure.equipment.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Equipamiento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
