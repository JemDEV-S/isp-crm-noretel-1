@extends('core::layouts.master')

@section('title', 'Detalle de Instalación')
@section('page-title', 'Instalación #' . $installation->id)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-tools"></i> Detalle de Instalación</h5>
                    <div class="d-flex gap-2">
                        @if($installation->status == 'scheduled')
                        <form action="{{ route('field-operations.installations.start', $installation->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-play"></i> Iniciar
                            </button>
                        </form>
                        @endif
                        @if($installation->status == 'in_progress')
                        <a href="{{ route('field-operations.installations.complete-form', $installation->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-check"></i> Completar
                        </a>
                        @endif
                        <a href="{{ route('field-operations.installations.edit', $installation->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Contrato:</label>
                        <p class="fw-bold">#{{ $installation->contract_id }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Cliente:</label>
                        <p class="fw-bold">{{ $installation->contract->customer->first_name ?? 'N/A' }} {{ $installation->contract->customer->last_name ?? '' }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Técnico:</label>
                        <p class="fw-bold">{{ $installation->technician->first_name ?? 'N/A' }} {{ $installation->technician->last_name ?? '' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Ruta:</label>
                        <p>
                            @if($installation->route)
                                <a href="{{ route('field-operations.routes.show', $installation->route->id) }}">
                                    {{ $installation->route->zone }} - {{ $installation->route->date->format('d/m/Y') }}
                                </a>
                            @else
                                <span class="text-muted">Sin ruta asignada</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Fecha Programada:</label>
                        <p class="fw-bold">{{ $installation->scheduled_date->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Fecha Completada:</label>
                        <p class="fw-bold">{{ $installation->completed_date ? $installation->completed_date->format('d/m/Y H:i') : 'N/A' }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="text-muted">Estado:</label>
                        <p>
                            @if($installation->status == 'scheduled')
                                <span class="badge bg-warning">Programada</span>
                            @elseif($installation->status == 'in_progress')
                                <span class="badge bg-primary">En Progreso</span>
                            @elseif($installation->status == 'completed')
                                <span class="badge bg-success">Completada</span>
                            @elseif($installation->status == 'cancelled')
                                <span class="badge bg-danger">Cancelada</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($installation->status) }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($installation->notes)
                <div class="mb-3">
                    <label class="text-muted">Notas:</label>
                    <p>{{ $installation->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        @if($installation->installedEquipment && $installation->installedEquipment->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-router"></i> Equipos Instalados</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Serial</th>
                                <th>MAC Address</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($installation->installedEquipment as $equipment)
                            <tr>
                                <td>{{ $equipment->equipment->model ?? 'N/A' }}</td>
                                <td>{{ $equipment->serial }}</td>
                                <td>{{ $equipment->mac_address ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $equipment->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($equipment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        @if($installation->usedMaterials && $installation->usedMaterials->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-boxes"></i> Materiales Utilizados</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Material</th>
                                <th>Cantidad</th>
                                <th>Unidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($installation->usedMaterials as $material)
                            <tr>
                                <td>{{ $material->material->name ?? 'N/A' }}</td>
                                <td>{{ $material->quantity }}</td>
                                <td>{{ $material->material->unit_of_measure ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        @if($installation->photos && $installation->photos->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-images"></i> Fotos de Instalación</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($installation->photos as $photo)
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <img src="{{ $photo->url }}" class="card-img-top" alt="Foto de instalación">
                            @if($photo->description)
                            <div class="card-body">
                                <p class="card-text">{{ $photo->description }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información</h5>
            </div>
            <div class="card-body">
                <p><strong>Creada:</strong> {{ $installation->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Última actualización:</strong> {{ $installation->updated_at->format('d/m/Y H:i') }}</p>
                <p><strong>Equipos instalados:</strong> {{ $installation->installedEquipment->count() ?? 0 }}</p>
                <p><strong>Materiales utilizados:</strong> {{ $installation->usedMaterials->count() ?? 0 }}</p>
                <p><strong>Fotos:</strong> {{ $installation->photos->count() ?? 0 }}</p>
            </div>
        </div>

        @if($installation->status != 'cancelled' && $installation->status != 'completed')
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Acciones</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('field-operations.installations.cancel', $installation->id) }}" method="POST" onsubmit="return confirm('¿Está seguro de cancelar esta instalación?')">
                    @csrf
                    <div class="mb-3">
                        <label for="reason" class="form-label">Motivo de cancelación:</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-ban"></i> Cancelar Instalación
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
