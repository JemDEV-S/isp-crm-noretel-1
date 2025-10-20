<?php

namespace Modules\NetworkInfrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NetworkInfrastructure\Services\NetworkAlertService;
use Illuminate\Support\Facades\Validator;

class NetworkAlertController extends Controller
{
    protected NetworkAlertService $alertService;

    public function __construct(NetworkAlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    public function index(): JsonResponse
    {
        $alerts = $this->alertService->getAllAlerts();
        return response()->json($alerts);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'network_equipment_id' => 'nullable|exists:network_equipment,id',
            'node_id' => 'nullable|exists:nodes,id',
            'alert_type' => 'required|string',
            'severity' => 'required|in:low,medium,high,critical',
            'description' => 'required|string',
            'alert_date' => 'nullable|date',
            'status' => 'nullable|in:open,acknowledged,resolved,closed',
            'additional_data' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $alert = $this->alertService->createAlert($request->all());
        return response()->json($alert, 201);
    }

    public function show(int $id): JsonResponse
    {
        $alert = $this->alertService->getAlertById($id);

        if (!$alert) {
            return response()->json(['message' => 'Alert not found'], 404);
        }

        return response()->json($alert);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'network_equipment_id' => 'nullable|exists:network_equipment,id',
            'node_id' => 'nullable|exists:nodes,id',
            'alert_type' => 'sometimes|string',
            'severity' => 'sometimes|in:low,medium,high,critical',
            'description' => 'sometimes|string',
            'alert_date' => 'nullable|date',
            'status' => 'sometimes|in:open,acknowledged,resolved,closed',
            'additional_data' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updated = $this->alertService->updateAlert($id, $request->all());

        if (!$updated) {
            return response()->json(['message' => 'Alert not found'], 404);
        }

        return response()->json(['message' => 'Alert updated successfully']);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->alertService->deleteAlert($id);

        if (!$deleted) {
            return response()->json(['message' => 'Alert not found'], 404);
        }

        return response()->json(['message' => 'Alert deleted successfully']);
    }

    public function getOpenAlerts(): JsonResponse
    {
        $alerts = $this->alertService->getOpenAlerts();
        return response()->json($alerts);
    }

    public function acknowledge(int $id): JsonResponse
    {
        $updated = $this->alertService->acknowledgeAlert($id);

        if (!$updated) {
            return response()->json(['message' => 'Alert not found'], 404);
        }

        return response()->json(['message' => 'Alert acknowledged successfully']);
    }

    public function resolve(int $id): JsonResponse
    {
        $updated = $this->alertService->resolveAlert($id);

        if (!$updated) {
            return response()->json(['message' => 'Alert not found'], 404);
        }

        return response()->json(['message' => 'Alert resolved successfully']);
    }

    public function close(int $id): JsonResponse
    {
        $updated = $this->alertService->closeAlert($id);

        if (!$updated) {
            return response()->json(['message' => 'Alert not found'], 404);
        }

        return response()->json(['message' => 'Alert closed successfully']);
    }
}
