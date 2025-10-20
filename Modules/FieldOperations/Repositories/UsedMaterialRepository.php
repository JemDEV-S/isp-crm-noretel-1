<?php

namespace Modules\FieldOperations\Repositories;

use Modules\FieldOperations\Models\UsedMaterial;
use Illuminate\Database\Eloquent\Collection;

class UsedMaterialRepository
{
    public function __construct(protected UsedMaterial $model)
    {
    }

    /**
     * Find material by ID
     */
    public function find(int $id): ?UsedMaterial
    {
        return $this->model->with(['installation', 'material'])->find($id);
    }

    /**
     * Create new used material
     */
    public function create(array $data): UsedMaterial
    {
        return $this->model->create($data);
    }

    /**
     * Update used material
     */
    public function update(UsedMaterial $material, array $data): bool
    {
        return $material->update($data);
    }

    /**
     * Delete used material
     */
    public function delete(UsedMaterial $material): bool
    {
        return $material->delete();
    }

    /**
     * Get materials by installation
     */
    public function getByInstallation(int $installationId): Collection
    {
        return $this->model->where('installation_id', $installationId)
            ->with(['material'])
            ->get();
    }

    /**
     * Bulk create materials
     */
    public function bulkCreate(array $materialsData): bool
    {
        return $this->model->insert($materialsData);
    }

    /**
     * Get total quantity used by material
     */
    public function getTotalQuantityByMaterial(int $materialId): int
    {
        return $this->model->where('material_id', $materialId)->sum('quantity');
    }

    /**
     * Get materials usage report by date range
     */
    public function getUsageReport($startDate, $endDate): Collection
    {
        return $this->model->whereHas('installation', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('completed_date', [$startDate, $endDate]);
        })
        ->with(['material'])
        ->get()
        ->groupBy('material_id');
    }
}
