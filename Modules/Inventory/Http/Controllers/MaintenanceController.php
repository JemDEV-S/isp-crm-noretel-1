<?php

namespace Modules\Inventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Inventory\Services\MaintenanceService;
use Modules\Inventory\Http\Requests\MaintenanceRequest;
use Modules\Inventory\Http\Resources\MaintenanceResource;

class MaintenanceController extends Controller
{
    protected $maintenanceService;

    public function __construct(MaintenanceService $maintenanceService)
    {
        $this->maintenanceService = $maintenanceService;
    }

    /**
     * Display a listing of maintenances.
     */
    public function index()
    {
        try {
            $maintenances = $this->maintenanceService->getAllMaintenances();
            return MaintenanceResource::collection($maintenances);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener mantenimientos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created maintenance.
     */
    public function store(MaintenanceRequest $request)
    {
        try {
            $maintenance = $this->maintenanceService->createMaintenance($request->validated());
            return new MaintenanceResource($maintenance);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified maintenance.
     */
    public function show(int $id)
    {
        try {
            $maintenance = $this->maintenanceService->getMaintenanceById($id);
            return new MaintenanceResource($maintenance);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Mantenimiento no encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified maintenance.
     */
    public function update(MaintenanceRequest $request, int $id)
    {
        try {
            $maintenance = $this->maintenanceService->updateMaintenance($id, $request->validated());
            return new MaintenanceResource($maintenance);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified maintenance.
     */
    public function destroy(int $id)
    {
        try {
            $this->maintenanceService->deleteMaintenance($id);
            return response()->json([
                'message' => 'Mantenimiento eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get scheduled maintenances.
     */
    public function scheduled()
    {
        try {
            $maintenances = $this->maintenanceService->getScheduledMaintenances();
            return MaintenanceResource::collection($maintenances);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener mantenimientos programados',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get overdue maintenances.
     */
    public function overdue()
    {
        try {
            $maintenances = $this->maintenanceService->getOverdueMaintenances();
            return MaintenanceResource::collection($maintenances);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener mantenimientos vencidos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get upcoming maintenances.
     */
    public function upcoming(Request $request)
    {
        $days = $request->get('days', 7);

        try {
            $maintenances = $this->maintenanceService->getUpcomingMaintenances($days);
            return MaintenanceResource::collection($maintenances);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener mantenimientos próximos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get maintenances by equipment.
     */
    public function byEquipment(int $equipmentId)
    {
        try {
            $maintenances = $this->maintenanceService->getMaintenancesByEquipment($equipmentId);
            return MaintenanceResource::collection($maintenances);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener mantenimientos del equipo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark maintenance as completed.
     */
    public function complete(Request $request, int $id)
    {
        $request->validate([
            'result' => 'required|string'
        ]);

        try {
            $maintenance = $this->maintenanceService->completeMaintenance($id, $request->result);
            return new MaintenanceResource($maintenance);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al completar mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Start maintenance.
     */
    public function start(int $id)
    {
        try {
            $maintenance = $this->maintenanceService->startMaintenance($id);
            return new MaintenanceResource($maintenance);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al iniciar mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel maintenance.
     */
    public function cancel(Request $request, int $id)
    {
        $request->validate([
            'reason' => 'nullable|string'
        ]);

        try {
            $maintenance = $this->maintenanceService->cancelMaintenance($id, $request->reason);
            return new MaintenanceResource($maintenance);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al cancelar mantenimiento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get maintenance statistics.
     */
    public function statistics()
    {
        try {
            $statistics = $this->maintenanceService->getMaintenanceStatistics();
            return response()->json($statistics);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener estadísticas',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
