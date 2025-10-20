<?php

namespace Modules\Inventory\Repositories\Contracts;

interface MaintenanceRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function getScheduled();
    public function getOverdue();
    public function getUpcoming(int $days = 7);
    public function getByEquipment(int $equipmentId);
    public function markAsCompleted(int $id, string $result = null);
}
