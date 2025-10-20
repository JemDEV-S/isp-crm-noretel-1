<?php

namespace Modules\Inventory\Repositories;

use Modules\Inventory\Entities\Equipment;
use Modules\Inventory\Repositories\Contracts\EquipmentRepositoryInterface;

class EquipmentRepository implements EquipmentRepositoryInterface
{
    protected $model;

    public function __construct(Equipment $equipment)
    {
        $this->model = $equipment;
    }

    public function all()
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function find(int $id)
    {
        return $this->model->with('maintenances')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $equipment = $this->find($id);
        $equipment->update($data);
        return $equipment->fresh();
    }

    public function delete(int $id)
    {
        $equipment = $this->find($id);
        return $equipment->delete();
    }

    public function getAvailable()
    {
        return $this->model->available()->get();
    }

    public function getLowStock()
    {
        return $this->model->lowStock()->get();
    }

    public function getByType(string $type)
    {
        return $this->model->where('equipment_type', $type)->get();
    }

    public function updateStock(int $id, int $quantity)
    {
        $equipment = $this->find($id);
        $equipment->current_stock += $quantity;
        $equipment->save();
        return $equipment;
    }
}
