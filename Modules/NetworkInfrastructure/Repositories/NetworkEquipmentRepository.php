<?php

namespace Modules\NetworkInfrastructure\Repositories;

use Modules\NetworkInfrastructure\Entities\NetworkEquipment;
use Illuminate\Database\Eloquent\Collection;

class NetworkEquipmentRepository
{
    public function getAll(): Collection
    {
        return NetworkEquipment::with(['node', 'networkAlerts'])->get();
    }

    public function findById(int $id): ?NetworkEquipment
    {
        return NetworkEquipment::with(['node', 'networkMonitoring', 'networkAlerts'])->find($id);
    }

    public function create(array $data): NetworkEquipment
    {
        return NetworkEquipment::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $equipment = NetworkEquipment::find($id);
        if (!$equipment) {
            return false;
        }
        return $equipment->update($data);
    }

    public function delete(int $id): bool
    {
        $equipment = NetworkEquipment::find($id);
        if (!$equipment) {
            return false;
        }
        return $equipment->delete();
    }

    public function getByNode(int $nodeId): Collection
    {
        return NetworkEquipment::where('node_id', $nodeId)->get();
    }

    public function getByStatus(string $status): Collection
    {
        return NetworkEquipment::where('status', $status)->get();
    }

    public function getByType(string $type): Collection
    {
        return NetworkEquipment::where('type', $type)->get();
    }
}
