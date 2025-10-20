<?php

namespace Modules\Inventory\Repositories;

use Modules\Inventory\Entities\Maintenance;
use Modules\Inventory\Repositories\Contracts\MaintenanceRepositoryInterface;

class MaintenanceRepository implements MaintenanceRepositoryInterface
{
    protected $model;

    public function __construct(Maintenance $maintenance)
    {
        $this->model = $maintenance;
    }

    public function all()
    {
        return $this->model->with(['equipment', 'maintenanceType'])
                          ->orderBy('scheduled_date', 'desc')
                          ->get();
    }

    public function find(int $id)
    {
        return $this->model->with(['equipment', 'maintenanceType'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $maintenance = $this->find($id);
        $maintenance->update($data);
        return $maintenance->fresh(['equipment', 'maintenanceType']);
    }

    public function delete(int $id)
    {
        $maintenance = $this->find($id);
        return $maintenance->delete();
    }

    public function getScheduled()
    {
        return $this->model->with(['equipment', 'maintenanceType'])
                          ->scheduled()
                          ->orderBy('scheduled_date')
                          ->get();
    }

    public function getOverdue()
    {
        return $this->model->with(['equipment', 'maintenanceType'])
                          ->overdue()
                          ->get();
    }

    public function getUpcoming(int $days = 7)
    {
        return $this->model->with(['equipment', 'maintenanceType'])
                          ->upcoming($days)
                          ->get();
    }

    public function getByEquipment(int $equipmentId)
    {
        return $this->model->with('maintenanceType')
                          ->where('equipment_id', $equipmentId)
                          ->orderBy('scheduled_date', 'desc')
                          ->get();
    }

    public function markAsCompleted(int $id, string $result = null)
    {
        $maintenance = $this->find($id);
        $maintenance->markAsCompleted($result);
        return $maintenance;
    }
}
