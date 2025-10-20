<?php

namespace Modules\Inventory\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Inventory\Services\EquipmentService;
use Modules\Inventory\Services\MaterialService;
use Modules\Inventory\Services\MaintenanceService;

class InventoryWebController extends Controller
{
    protected $equipmentService;
    protected $materialService;
    protected $maintenanceService;

    public function __construct(
        EquipmentService $equipmentService,
        MaterialService $materialService,
        MaintenanceService $maintenanceService
    ) {
        $this->equipmentService = $equipmentService;
        $this->materialService = $materialService;
        $this->maintenanceService = $maintenanceService;
    }

    /**
     * Dashboard principal
     */
    public function dashboard()
    {
        $totalEquipment = $this->equipmentService->getAllEquipment()->count();
        $totalMaterials = $this->materialService->getAllMaterials()->count();
        $lowStockEquipment = $this->equipmentService->getLowStockEquipment();
        $lowStockMaterials = $this->materialService->getLowStockMaterials();
        $lowStockCount = $lowStockEquipment->count() + $lowStockMaterials->count();
        $overdueMaintenances = $this->maintenanceService->getOverdueMaintenances()->count();
        $upcomingMaintenances = $this->maintenanceService->getUpcomingMaintenances(7);

        return view('inventory::dashboard', compact(
            'totalEquipment',
            'totalMaterials',
            'lowStockCount',
            'lowStockEquipment',
            'overdueMaintenances',
            'upcomingMaintenances'
        ));
    }

    /**
     * Equipment views
     */
    public function equipmentIndex()
    {
        $equipment = $this->equipmentService->getAllEquipment();
        return view('inventory::equipment.index', compact('equipment'));
    }

    public function equipmentShow($id)
    {
        $equipment = $this->equipmentService->getEquipmentById($id);
        return view('inventory::equipment.show', compact('equipment'));
    }

    public function equipmentLowStock()
    {
        $equipment = $this->equipmentService->getLowStockEquipment();
        return view('inventory::equipment.index', compact('equipment'));
    }

    /**
     * Material views
     */
    public function materialsIndex()
    {
        $materials = $this->materialService->getAllMaterials();
        return view('inventory::materials.index', compact('materials'));
    }

    public function materialsLowStock()
    {
        $materials = $this->materialService->getLowStockMaterials();
        return view('inventory::materials.index', compact('materials'));
    }

    /**
     * Maintenance views
     */
    public function maintenancesIndex()
    {
        $maintenances = $this->maintenanceService->getAllMaintenances();
        return view('inventory::maintenances.index', compact('maintenances'));
    }

    public function maintenancesOverdue()
    {
        $maintenances = $this->maintenanceService->getOverdueMaintenances();
        return view('inventory::maintenances.index', compact('maintenances'));
    }

    public function maintenancesUpcoming()
    {
        $maintenances = $this->maintenanceService->getUpcomingMaintenances(7);
        return view('inventory::maintenances.index', compact('maintenances'));
    }

    public function maintenancesShow($id)
    {
        $maintenance = $this->maintenanceService->getMaintenanceById($id);
        return view('inventory::maintenances.show', compact('maintenance'));
    }

    public function maintenancesStart($id)
    {
        $this->maintenanceService->startMaintenance($id);
        return redirect()->route('inventory.maintenances.index')
                        ->with('success', 'Mantenimiento iniciado correctamente');
    }
}
