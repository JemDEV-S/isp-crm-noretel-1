<?php

namespace Modules\NetworkInfrastructure\Http\Controllers\Web;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NetworkInfrastructure\Services\NetworkAlertService;

class AlertWebController extends Controller
{
    protected NetworkAlertService $alertService;

    public function __construct(NetworkAlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    public function index(Request $request)
    {
        if ($request->has('status')) {
            $alerts = $this->alertService->getAlertsByStatus($request->status);
        } else {
            $alerts = $this->alertService->getAllAlerts();
        }

        // Contar alertas por severidad
        $alertsBySeverity = [
            'critical' => $alerts->where('severity', 'critical')->count(),
            'high' => $alerts->where('severity', 'high')->count(),
            'medium' => $alerts->where('severity', 'medium')->count(),
            'low' => $alerts->where('severity', 'low')->count(),
        ];

        return view('networkinfrastructure::alerts.index', compact('alerts', 'alertsBySeverity'));
    }

    public function show($id)
    {
        $alert = $this->alertService->getAlertById($id);
        if (!$alert) {
            return redirect()->route('network-infrastructure.alerts.index')
                ->with('error', 'Alerta no encontrada');
        }
        return view('networkinfrastructure::alerts.show', compact('alert'));
    }

    public function acknowledge($id)
    {
        $updated = $this->alertService->acknowledgeAlert($id);

        if (!$updated) {
            return redirect()->route('network-infrastructure.alerts.index')
                ->with('error', 'Alerta no encontrada');
        }

        return redirect()->route('network-infrastructure.alerts.index')
            ->with('success', 'Alerta reconocida exitosamente');
    }

    public function resolve($id)
    {
        $updated = $this->alertService->resolveAlert($id);

        if (!$updated) {
            return redirect()->route('network-infrastructure.alerts.index')
                ->with('error', 'Alerta no encontrada');
        }

        return redirect()->route('network-infrastructure.alerts.index')
            ->with('success', 'Alerta resuelta exitosamente');
    }

    public function close($id)
    {
        $updated = $this->alertService->closeAlert($id);

        if (!$updated) {
            return redirect()->route('network-infrastructure.alerts.index')
                ->with('error', 'Alerta no encontrada');
        }

        return redirect()->route('network-infrastructure.alerts.index')
            ->with('success', 'Alerta cerrada exitosamente');
    }
}
