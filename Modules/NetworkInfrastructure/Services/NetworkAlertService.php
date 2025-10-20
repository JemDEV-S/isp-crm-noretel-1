<?php

namespace Modules\NetworkInfrastructure\Services;

use Modules\NetworkInfrastructure\Repositories\NetworkAlertRepository;
use Modules\NetworkInfrastructure\Entities\NetworkAlert;
use Illuminate\Database\Eloquent\Collection;

class NetworkAlertService
{
    protected NetworkAlertRepository $repository;

    public function __construct(NetworkAlertRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAlerts(): Collection
    {
        return $this->repository->getAll();
    }

    public function getAlertById(int $id): ?NetworkAlert
    {
        return $this->repository->findById($id);
    }

    public function createAlert(array $data): NetworkAlert
    {
        if (!isset($data['alert_date'])) {
            $data['alert_date'] = now();
        }

        return $this->repository->create($data);
    }

    public function updateAlert(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    public function deleteAlert(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getAlertsByStatus(string $status): Collection
    {
        return $this->repository->getByStatus($status);
    }

    public function getAlertsBySeverity(string $severity): Collection
    {
        return $this->repository->getBySeverity($severity);
    }

    public function getAlertsByNode(int $nodeId): Collection
    {
        return $this->repository->getByNode($nodeId);
    }

    public function getAlertsByEquipment(int $equipmentId): Collection
    {
        return $this->repository->getByEquipment($equipmentId);
    }

    public function getOpenAlerts(): Collection
    {
        return $this->repository->getOpenAlerts();
    }

    public function acknowledgeAlert(int $id): bool
    {
        return $this->repository->update($id, ['status' => 'acknowledged']);
    }

    public function resolveAlert(int $id): bool
    {
        return $this->repository->update($id, ['status' => 'resolved']);
    }

    public function closeAlert(int $id): bool
    {
        return $this->repository->update($id, ['status' => 'closed']);
    }
}
