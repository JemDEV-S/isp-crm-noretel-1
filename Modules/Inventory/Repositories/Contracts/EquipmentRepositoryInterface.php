<?php

namespace Modules\Inventory\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Modules\Inventory\Entities\Equipment;

interface EquipmentRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function getAvailable();
    public function getLowStock();
    public function getByType(string $type);
    public function updateStock(int $id, int $quantity);
}
