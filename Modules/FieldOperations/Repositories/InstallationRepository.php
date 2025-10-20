<?php

namespace Modules\FieldOperations\Repositories;

use Modules\FieldOperations\Models\Installation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class InstallationRepository
{
    public function __construct(protected Installation $model)
    {
    }

    /**
     * Get all installations with pagination
     */
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->with([
            'contract.customer',
            'technician',
            'route',
            'installedEquipment.equipment',
            'usedMaterials.material',
            'photos'
        ]);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['technician_id'])) {
            $query->where('technician_id', $filters['technician_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('scheduled_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('scheduled_date', '<=', $filters['date_to']);
        }

        return $query->orderBy('scheduled_date', 'desc')->paginate($perPage);
    }

    /**
     * Find installation by ID
     */
    public function find(int $id): ?Installation
    {
        return $this->model->with([
            'contract.customer',
            'technician',
            'route',
            'installedEquipment.equipment',
            'usedMaterials.material',
            'photos'
        ])->find($id);
    }

    /**
     * Create new installation
     */
    public function create(array $data): Installation
    {
        return $this->model->create($data);
    }

    /**
     * Update installation
     */
    public function update(Installation $installation, array $data): bool
    {
        return $installation->update($data);
    }

    /**
     * Delete installation
     */
    public function delete(Installation $installation): bool
    {
        return $installation->delete();
    }

    /**
     * Get scheduled installations
     */
    public function getScheduled(): Collection
    {
        return $this->model->scheduled()->with(['contract', 'technician'])->get();
    }

    /**
     * Get completed installations
     */
    public function getCompleted(): Collection
    {
        return $this->model->completed()->with(['contract', 'technician'])->get();
    }

    /**
     * Get installations by technician
     */
    public function getByTechnician(int $technicianId): Collection
    {
        return $this->model->byTechnician($technicianId)
            ->with(['contract', 'route'])
            ->get();
    }

    /**
     * Get installations by date range
     */
    public function getByDateRange($startDate, $endDate): Collection
    {
        return $this->model->byDateRange($startDate, $endDate)
            ->with(['contract', 'technician', 'route'])
            ->get();
    }

    /**
     * Get installations by contract
     */
    public function getByContract(int $contractId): Collection
    {
        return $this->model->where('contract_id', $contractId)
            ->with(['technician', 'installedEquipment', 'usedMaterials', 'photos'])
            ->get();
    }

    /**
     * Get installations by route
     */
    public function getByRoute(int $routeId): Collection
    {
        return $this->model->where('route_id', $routeId)
            ->with(['contract', 'technician'])
            ->get();
    }

    /**
     * Count installations by status
     */
    public function countByStatus(string $status): int
    {
        return $this->model->where('status', $status)->count();
    }

    /**
     * Get installations for today by technician
     */
    public function getTodayByTechnician(int $technicianId): Collection
    {
        return $this->model->byTechnician($technicianId)
            ->whereDate('scheduled_date', today())
            ->with(['contract', 'route'])
            ->orderBy('scheduled_date')
            ->get();
    }
}
