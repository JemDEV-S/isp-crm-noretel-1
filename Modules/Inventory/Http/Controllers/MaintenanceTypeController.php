<?php

namespace Modules\Inventory\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Inventory\Services\MaintenanceTypeService;
use Modules\Inventory\Http\Requests\MaintenanceTypeRequest;
use Modules\Inventory\Http\Resources\MaintenanceTypeResource;

class MaintenanceTypeController extends Controller
{
    protected $maintenanceTypeService;

    public function __construct(MaintenanceTypeService $maintenanceTypeService)
    {
        $this->maintenanceTypeService = $maintenanceTypeService;
    }

    /**
     * Display a listing of maintenance types.
     */
    public function index()
    {
        try {
            $types = $this->maintenanceTypeService->getAllMaintenanceTypes();
            return MaintenanceTypeResource::collection($types);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener tipos de mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created maintenance type.
     */
    public function store(MaintenanceTypeRequest $request)
    {
        try {
            $type = $this->maintenanceTypeService->createMaintenanceType($request->validated());
            return new MaintenanceTypeResource($type);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear tipo de mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified maintenance type.
     */
    public function show(int $id)
    {
        try {
            $type = $this->maintenanceTypeService->getMaintenanceTypeById($id);
            return new MaintenanceTypeResource($type);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Tipo de mantenimiento no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified maintenance type.
     */
    public function update(MaintenanceTypeRequest $request, int $id)
    {
        try {
            $type = $this->maintenanceTypeService->updateMaintenanceType($id, $request->validated());
            return new MaintenanceTypeResource($type);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar tipo de mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified maintenance type.
     */
    public function destroy(int $id)
    {
        try {
            $this->maintenanceTypeService->deleteMaintenanceType($id);
            return response()->json([
                'message' => 'Tipo de mantenimiento eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar tipo de mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active maintenance types.
     */
    public function active()
    {
        try {
            $types = $this->maintenanceTypeService->getActiveMaintenanceTypes();
            return MaintenanceTypeResource::collection($types);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener tipos de mantenimiento activos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
