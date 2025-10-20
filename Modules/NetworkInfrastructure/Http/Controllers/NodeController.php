<?php

namespace Modules\NetworkInfrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NetworkInfrastructure\Services\NodeService;
use Illuminate\Support\Facades\Validator;

class NodeController extends Controller
{
    protected NodeService $nodeService;

    public function __construct(NodeService $nodeService)
    {
        $this->nodeService = $nodeService;
    }

    public function index(): JsonResponse
    {
        $nodes = $this->nodeService->getAllNodes();
        return response()->json($nodes);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'coordinates' => 'nullable|string',
            'total_capacity' => 'required|integer|min:0',
            'used_capacity' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive,maintenance,failed',
            'connection_type' => 'nullable|string',
            'node_type' => 'required|string',
            'technical_configuration' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $node = $this->nodeService->createNode($request->all());
        return response()->json($node, 201);
    }

    public function show(int $id): JsonResponse
    {
        $node = $this->nodeService->getNodeById($id);

        if (!$node) {
            return response()->json(['message' => 'Node not found'], 404);
        }

        return response()->json($node);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
            'coordinates' => 'nullable|string',
            'total_capacity' => 'sometimes|integer|min:0',
            'used_capacity' => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:active,inactive,maintenance,failed',
            'connection_type' => 'nullable|string',
            'node_type' => 'sometimes|string',
            'technical_configuration' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updated = $this->nodeService->updateNode($id, $request->all());

        if (!$updated) {
            return response()->json(['message' => 'Node not found'], 404);
        }

        return response()->json(['message' => 'Node updated successfully']);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->nodeService->deleteNode($id);

        if (!$deleted) {
            return response()->json(['message' => 'Node not found'], 404);
        }

        return response()->json(['message' => 'Node deleted successfully']);
    }
}
