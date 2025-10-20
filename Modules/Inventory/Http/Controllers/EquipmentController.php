<?php

namespace Modules\Inventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Inventory\Services\EquipmentService;
use Modules\Inventory\Http\Requests\EquipmentRequest;
use Modules\Inventory\Http\Resources\EquipmentResource;

class EquipmentController extends Controller
{
    protected $equipmentService;

    public function __construct(EquipmentService $equipmentService)
    {
        $this->equipmentService = $equipmentService;
    }

    /**
     * Display a listing of equipment.
     */
    public function index()
    {
        try {
            $equipment = $this->equipmentService->getAllEquipment();
            return EquipmentResource::collection($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener equipos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created equipment.
     */
    public function store(EquipmentRequest $request)
    {
        try {
            $equipment = $this->equipmentService->createEquipment($request->validated());
            return new EquipmentResource($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear equipo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified equipment.
     */
    public function show(int $id)
    {
        try {
            $equipment = $this->equipmentService->getEquipmentById($id);
            return new EquipmentResource($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Equipo no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified equipment.
     */
    public function update(EquipmentRequest $request, int $id)
    {
        try {
            $equipment = $this->equipmentService->updateEquipment($id, $request->validated());
            return new EquipmentResource($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar equipo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified equipment.
     */
    public function destroy(int $id)
    {
        try {
            $this->equipmentService->deleteEquipment($id);
            return response()->json([
                'message' => 'Equipo eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar equipo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available equipment.
     */
    public function available()
    {
        try {
            $equipment = $this->equipmentService->getAvailableEquipment();
            return EquipmentResource::collection($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener equipos disponibles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get low stock equipment.
     */
    public function lowStock()
    {
        try {
            $equipment = $this->equipmentService->getLowStockEquipment();
            return EquipmentResource::collection($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener equipos con stock bajo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get equipment by type.
     */
    public function byType(string $type)
    {
        try {
            $equipment = $this->equipmentService->getEquipmentByType($type);
            return EquipmentResource::collection($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener equipos por tipo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Adjust equipment stock.
     */
    public function adjustStock(Request $request, int $id)
    {
        $request->validate([
            'quantity' => 'required|integer',
            'type' => 'required|in:add,subtract'
        ]);

        try {
            $equipment = $this->equipmentService->adjustStock(
                $id,
                $request->quantity,
                $request->type
            );
            return new EquipmentResource($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al ajustar stock',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get stock alerts.
     */
    public function stockAlerts()
    {
        try {
            $alerts = $this->equipmentService->getStockAlerts();
            return response()->json($alerts);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener alertas de stock',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
