<?php

namespace Modules\NetworkInfrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NetworkInfrastructure\Services\NetworkEquipmentService;
use Illuminate\Support\Facades\Validator;

class NetworkEquipmentController extends Controller
{
    protected NetworkEquipmentService $equipmentService;

    public function __construct(NetworkEquipmentService $equipmentService)
    {
        $this->equipmentService = $equipmentService;
    }

    public function index(): JsonResponse
    {
        $equipment = $this->equipmentService->getAllEquipment();
        return response()->json($equipment);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'node_id' => 'required|exists:nodes,id',
            'type' => 'required|string',
            'model' => 'required|string',
            'ip' => 'nullable|ip',
            'mac_address' => 'nullable|string',
            'total_ports' => 'nullable|integer|min:0',
            'used_ports' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive,maintenance,failed',
            'firmware_version' => 'nullable|string',
            'configuration' => 'nullable|string',
            'last_maintenance' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $equipment = $this->equipmentService->createEquipment($request->all());
        return response()->json($equipment, 201);
    }

    public function show(int $id): JsonResponse
    {
        $equipment = $this->equipmentService->getEquipmentById($id);

        if (!$equipment) {
            return response()->json(['message' => 'Equipment not found'], 404);
        }

        return response()->json($equipment);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'node_id' => 'sometimes|exists:nodes,id',
            'type' => 'sometimes|string',
            'model' => 'sometimes|string',
            'ip' => 'nullable|ip',
            'mac_address' => 'nullable|string',
            'total_ports' => 'nullable|integer|min:0',
            'used_ports' => 'nullable|integer|min:0',
            'status' => 'sometimes|in:active,inactive,maintenance,failed',
            'firmware_version' => 'nullable|string',
            'configuration' => 'nullable|string',
            'last_maintenance' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updated = $this->equipmentService->updateEquipment($id, $request->all());

        if (!$updated) {
            return response()->json(['message' => 'Equipment not found'], 404);
        }

        return response()->json(['message' => 'Equipment updated successfully']);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->equipmentService->deleteEquipment($id);

        if (!$deleted) {
            return response()->json(['message' => 'Equipment not found'], 404);
        }

        return response()->json(['message' => 'Equipment deleted successfully']);
    }
}
