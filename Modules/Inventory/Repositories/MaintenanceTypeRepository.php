<?php

namespace Modules\Inventory\Repositories;

use Modules\Inventory\Entities\MaintenanceType;
use Modules\Inventory\Repositories\Contracts\MaintenanceTypeRepositoryInterface;

class MaintenanceTypeRepository implements MaintenanceTypeRepositoryInterface
{
    protected $model;

    public function __construct(MaintenanceType $maintenanceType)
    {
        $this->model = $maintenanceType;
    }

    public function all()
    {
        return $this->model->orderBy('name')->get();
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $type = $this->find($id);
        $type->update($data);
        return $type->fresh();
    }

    public function delete(int $id)
    {
        $type = $this->find($id);
        return $type->delete();
    }

    public function getActive()
    {
        return $this->model->active()->get();
    }
}
