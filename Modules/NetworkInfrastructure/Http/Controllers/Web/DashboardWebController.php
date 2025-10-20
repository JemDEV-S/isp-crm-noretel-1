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
        // Nodos
        $nodes = $this->nodeService->getAllNodes();
        $totalNodes = $nodes->count();
        $activeNodes = $nodes->where('status', 'active')->count();

        // Equipamiento
        $equipment = $this->equipmentService->getAllEquipment();
        $totalEquipment = $equipment->count();
        $activeEquipment = $equipment->where('status', 'active')->count();

        // Alertas
        $alerts = $this->alertService->getAllAlerts();
        $openAlerts = $alerts->where('status', 'open')->count();
        $totalAlerts = $alerts->count();
        $criticalAlerts = $alerts->where('severity', 'critical')->where('status', 'open')->count();
        $highAlerts = $alerts->where('severity', 'high')->where('status', 'open')->count();
        $mediumAlerts = $alerts->where('severity', 'medium')->where('status', 'open')->count();
        $lowAlerts = $alerts->where('severity', 'low')->where('status', 'open')->count();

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

        // Distribución de nodos por tipo
        $nodesByType = $nodes->groupBy('node_type')->map(function ($group) {
            return $group->count();
        })->toArray();

        // Distribución de equipos por tipo
        $equipmentByType = $equipment->groupBy('type')->map(function ($group) {
            return $group->count();
        })->toArray();

        // Obtener alertas recientes (últimas 10)
        $recentAlerts = $alerts->sortByDesc('created_at')->take(10);

        // Obtener nodos ordenados por capacidad usada (primeros 10)
        $nodes = $nodes->sortByDesc(function ($node) {
            return $node->total_capacity > 0 ? ($node->used_capacity / $node->total_capacity) : 0;
        })->take(10);

        return view('networkinfrastructure::dashboard.index', compact(
            'totalNodes',
            'activeNodes',
            'totalEquipment',
            'activeEquipment',
            'openAlerts',
            'totalAlerts',
            'criticalAlerts',
            'highAlerts',
            'mediumAlerts',
            'lowAlerts',
            'averageCapacity',
            'nodesByType',
            'equipmentByType',
            'recentAlerts',
            'nodes'
        ));
    }
}
