<?php

namespace Modules\NetworkInfrastructure\Services;

use Modules\NetworkInfrastructure\Repositories\NetworkEquipmentRepository;
use Modules\NetworkInfrastructure\Entities\NetworkEquipment;
use Illuminate\Database\Eloquent\Collection;

class NetworkEquipmentService
{
    protected NetworkEquipmentRepository $repository;

    public function __construct(NetworkEquipmentRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllEquipment(): Collection
    {
        return $this->repository->getAll();
    }

    public function getEquipmentById(int $id): ?NetworkEquipment
    {
        return $this->repository->findById($id);
    }

    public function createEquipment(array $data): NetworkEquipment
    {
        return $this->repository->create($data);
    }

    public function updateEquipment(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    public function deleteEquipment(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getEquipmentByNode(int $nodeId): Collection
    {
        return $this->repository->getByNode($nodeId);
    }

    public function getEquipmentByStatus(string $status): Collection
    {
        return $this->repository->getByStatus($status);
    }

    public function getEquipmentByType(string $type): Collection
    {
        return $this->repository->getByType($type);
    }
}
