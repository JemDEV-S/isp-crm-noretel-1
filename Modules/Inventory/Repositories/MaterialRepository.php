<?php

namespace Modules\Inventory\Repositories;

use Modules\Inventory\Entities\Material;
use Modules\Inventory\Repositories\Contracts\MaterialRepositoryInterface;

class MaterialRepository implements MaterialRepositoryInterface
{
    protected $model;

    public function __construct(Material $material)
    {
        $this->model = $material;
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
        $material = $this->find($id);
        $material->update($data);
        return $material->fresh();
    }

    public function delete(int $id)
    {
        $material = $this->find($id);
        return $material->delete();
    }

    public function getLowStock()
    {
        return $this->model->lowStock()->get();
    }

    public function getByType(string $type)
    {
        return $this->model->ofType($type)->get();
    }

    public function updateStock(int $id, int $quantity)
    {
        $material = $this->find($id);
        $material->current_stock += $quantity;
        $material->save();
        return $material;
    }
}
