<?php

namespace Modules\NetworkInfrastructure\Http\Controllers\Web;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NetworkInfrastructure\Services\NodeService;
use Modules\NetworkInfrastructure\Services\NetworkEquipmentService;
use Modules\NetworkInfrastructure\Services\NetworkAlertService;

class DashboardWebController extends Controller
{
    protected NodeService $nodeService;
    protected NetworkEquipmentService $equipmentService;
    protected NetworkAlertService $alertService;

    public function __construct(
        NodeService $nodeService,
        NetworkEquipmentService $equipmentService,
        NetworkAlertService $alertService
    ) {
        $this->nodeService = $nodeService;
        $this->equipmentService = $equipmentService;
        $this->alertService = $alertService;
    }

    public function index()
    {
        $nodes = $this->nodeService->getAllNodes();
        $totalNodes = $nodes->count();

        $equipment = $this->equipmentService->getAllEquipment();
        $activeEquipment = $equipment->where('status', 'active')->count();

        $openAlerts = $this->alertService->getOpenAlerts()->count();

        // Calcular capacidad promedio
        $averageCapacity = 0;
        if ($totalNodes > 0) {
            $totalCapacityUsed = $nodes->sum(function ($node) {
                return $node->total_capacity > 0
                    ? ($node->used_capacity / $node->total_capacity) * 100
                    : 0;
            });
            $averageCapacity = round($totalCapacityUsed / $totalNodes, 2);
        }

        // Obtener alertas recientes (últimas 5)
        $recentAlerts = $this->alertService->getAllAlerts()->take(5);

        return view('networkinfrastructure::dashboard.index', compact(
            'totalNodes',
            'activeEquipment',
            'openAlerts',
            'averageCapacity',
            'recentAlerts',
            'nodes'
        ));
    }
}
