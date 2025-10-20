<?php

namespace Modules\Inventory\Repositories\Contracts;

interface MaterialRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function getLowStock();
    public function getByType(string $type);
    public function updateStock(int $id, int $quantity);
}
