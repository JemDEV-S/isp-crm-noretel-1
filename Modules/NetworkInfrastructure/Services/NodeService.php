<?php

namespace Modules\NetworkInfrastructure\Services;

use Modules\NetworkInfrastructure\Repositories\NodeRepository;
use Modules\NetworkInfrastructure\Entities\Node;
use Illuminate\Database\Eloquent\Collection;

class NodeService
{
    protected NodeRepository $repository;

    public function __construct(NodeRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllNodes(): Collection
    {
        return $this->repository->getAll();
    }

    public function getNodeById(int $id): ?Node
    {
        return $this->repository->findById($id);
    }

    public function createNode(array $data): Node
    {
        return $this->repository->create($data);
    }

    public function updateNode(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    public function deleteNode(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getNodesByStatus(string $status): Collection
    {
        return $this->repository->getByStatus($status);
    }

    public function getNodesWithCapacity(): Collection
    {
        return $this->repository->getWithCapacity();
    }

    public function updateCapacity(int $nodeId, int $capacityChange): bool
    {
        $node = $this->repository->findById($nodeId);

        if (!$node) {
            return false;
        }

        $newUsedCapacity = $node->used_capacity + $capacityChange;

        if ($newUsedCapacity < 0 || $newUsedCapacity > $node->total_capacity) {
            return false;
        }

        return $this->repository->update($nodeId, ['used_capacity' => $newUsedCapacity]);
    }
}
