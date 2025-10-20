<?php

namespace Modules\NetworkInfrastructure\Repositories;

use Modules\NetworkInfrastructure\Entities\NetworkAlert;
use Illuminate\Database\Eloquent\Collection;

class NetworkAlertRepository
{
    public function getAll(): Collection
    {
        return NetworkAlert::with(['node', 'networkEquipment'])
            ->orderBy('alert_date', 'desc')
            ->get();
    }

    public function findById(int $id): ?NetworkAlert
    {
        return NetworkAlert::with(['node', 'networkEquipment'])->find($id);
    }

    public function create(array $data): NetworkAlert
    {
        return NetworkAlert::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $alert = NetworkAlert::find($id);
        if (!$alert) {
            return false;
        }
        return $alert->update($data);
    }

    public function delete(int $id): bool
    {
        $alert = NetworkAlert::find($id);
        if (!$alert) {
            return false;
        }
        return $alert->delete();
    }

    public function getByStatus(string $status): Collection
    {
        return NetworkAlert::where('status', $status)
            ->orderBy('alert_date', 'desc')
            ->get();
    }

    public function getBySeverity(string $severity): Collection
    {
        return NetworkAlert::where('severity', $severity)
            ->orderBy('alert_date', 'desc')
            ->get();
    }

    public function getByNode(int $nodeId): Collection
    {
        return NetworkAlert::where('node_id', $nodeId)
            ->orderBy('alert_date', 'desc')
            ->get();
    }

    public function getByEquipment(int $equipmentId): Collection
    {
        return NetworkAlert::where('network_equipment_id', $equipmentId)
            ->orderBy('alert_date', 'desc')
            ->get();
    }

    public function getOpenAlerts(): Collection
    {
        return NetworkAlert::where('status', 'open')
            ->orderBy('severity', 'desc')
            ->orderBy('alert_date', 'desc')
            ->get();
    }
}
