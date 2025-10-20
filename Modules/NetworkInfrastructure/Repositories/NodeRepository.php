<?php

namespace Modules\NetworkInfrastructure\Repositories;

use Modules\NetworkInfrastructure\Entities\Node;
use Illuminate\Database\Eloquent\Collection;

class NodeRepository
{
    public function getAll(): Collection
    {
        return Node::with(['networkEquipment', 'networkAlerts'])->get();
    }

    public function findById(int $id): ?Node
    {
        return Node::with(['networkEquipment', 'networkMonitoring', 'networkAlerts'])->find($id);
    }

    public function create(array $data): Node
    {
        return Node::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $node = Node::find($id);
        if (!$node) {
            return false;
        }
        return $node->update($data);
    }

    public function delete(int $id): bool
    {
        $node = Node::find($id);
        if (!$node) {
            return false;
        }
        return $node->delete();
    }

    public function getByStatus(string $status): Collection
    {
        return Node::where('status', $status)->get();
    }

    public function getWithCapacity(): Collection
    {
        return Node::whereColumn('used_capacity', '<', 'total_capacity')->get();
    }
}
