<?php

namespace Modules\FieldOperations\Repositories;

use Modules\FieldOperations\Models\InstalledEquipment;
use Illuminate\Database\Eloquent\Collection;

class InstalledEquipmentRepository
{
    public function __construct(protected InstalledEquipment $model)
    {
    }

    /**
     * Find equipment by ID
     */
    public function find(int $id): ?InstalledEquipment
    {
        return $this->model->with(['installation', 'equipment'])->find($id);
    }

    /**
     * Create new installed equipment
     */
    public function create(array $data): InstalledEquipment
    {
        return $this->model->create($data);
    }

    /**
     * Update installed equipment
     */
    public function update(InstalledEquipment $equipment, array $data): bool
    {
        return $equipment->update($data);
    }

    /**
     * Delete installed equipment
     */
    public function delete(InstalledEquipment $equipment): bool
    {
        return $equipment->delete();
    }

    /**
     * Get equipment by installation
     */
    public function getByInstallation(int $installationId): Collection
    {
        return $this->model->where('installation_id', $installationId)
            ->with(['equipment'])
            ->get();
    }

    /**
     * Get equipment by serial
     */
    public function findBySerial(string $serial): ?InstalledEquipment
    {
        return $this->model->bySerial($serial)
            ->with(['installation', 'equipment'])
            ->first();
    }

    /**
     * Get active equipment
     */
    public function getActive(): Collection
    {
        return $this->model->active()->with(['equipment'])->get();
    }

    /**
     * Bulk create equipment
     */
    public function bulkCreate(array $equipmentData): bool
    {
        return $this->model->insert($equipmentData);
    }
}
