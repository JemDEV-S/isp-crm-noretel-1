<?php

namespace Modules\Inventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Inventory\Services\MaterialService;
use Modules\Inventory\Http\Requests\MaterialRequest;
use Modules\Inventory\Http\Resources\MaterialResource;

class MaterialController extends Controller
{
    protected $materialService;

    public function __construct(MaterialService $materialService)
    {
        $this->materialService = $materialService;
    }

    /**
     * Display a listing of materials.
     */
    public function index()
    {
        try {
            $materials = $this->materialService->getAllMaterials();
            return MaterialResource::collection($materials);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener materiales',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created material.
     */
    public function store(MaterialRequest $request)
    {
        try {
            $material = $this->materialService->createMaterial($request->validated());
            return new MaterialResource($material);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear material',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified material.
     */
    public function show(int $id)
    {
        try {
            $material = $this->materialService->getMaterialById($id);
            return new MaterialResource($material);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Material no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified material.
     */
    public function update(MaterialRequest $request, int $id)
    {
        try {
            $material = $this->materialService->updateMaterial($id, $request->validated());
            return new MaterialResource($material);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar material',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified material.
     */
    public function destroy(int $id)
    {
        try {
            $this->materialService->deleteMaterial($id);
            return response()->json([
                'message' => 'Material eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar material',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get low stock materials.
     */
    public function lowStock()
    {
        try {
            $materials = $this->materialService->getLowStockMaterials();
            return MaterialResource::collection($materials);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener materiales con stock bajo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get materials by type.
     */
    public function byType(string $type)
    {
        try {
            $materials = $this->materialService->getMaterialsByType($type);
            return MaterialResource::collection($materials);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener materiales por tipo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Adjust material stock.
     */
    public function adjustStock(Request $request, int $id)
    {
        $request->validate([
            'quantity' => 'required|integer',
            'type' => 'required|in:add,subtract'
        ]);

        try {
            $material = $this->materialService->adjustStock(
                $id,
                $request->quantity,
                $request->type
            );
            return new MaterialResource($material);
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
            $alerts = $this->materialService->getStockAlerts();
            return response()->json($alerts);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener alertas de stock',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get inventory value statistics.
     */
    public function inventoryValue()
    {
        try {
            $value = $this->materialService->getInventoryValue();
            return response()->json($value);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener valor del inventario',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
