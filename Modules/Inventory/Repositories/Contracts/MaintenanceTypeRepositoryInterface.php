<?php

namespace Modules\Inventory\Repositories\Contracts;

interface MaintenanceTypeRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function getActive();
}
