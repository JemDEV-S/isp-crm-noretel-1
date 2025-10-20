<?php

namespace Modules\NetworkInfrastructure\Http\Controllers\Web;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NetworkInfrastructure\Services\NetworkEquipmentService;

class EquipmentWebController extends Controller
{
    protected NetworkEquipmentService $equipmentService;

    public function __construct(NetworkEquipmentService $equipmentService)
    {
        $this->equipmentService = $equipmentService;
    }

    public function index()
    {
        $equipment = $this->equipmentService->getAllEquipment();
        return view('networkinfrastructure::equipment.index', compact('equipment'));
    }

    public function create()
    {
        return view('networkinfrastructure::equipment.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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

        $this->equipmentService->createEquipment($validated);

        return redirect()->route('network-infrastructure.equipment.index')
            ->with('success', 'Equipo creado exitosamente');
    }

    public function show($id)
    {
        $equipment = $this->equipmentService->getEquipmentById($id);
        if (!$equipment) {
            return redirect()->route('network-infrastructure.equipment.index')
                ->with('error', 'Equipo no encontrado');
        }
        return view('networkinfrastructure::equipment.show', compact('equipment'));
    }

    public function edit($id)
    {
        $equipment = $this->equipmentService->getEquipmentById($id);
        if (!$equipment) {
            return redirect()->route('network-infrastructure.equipment.index')
                ->with('error', 'Equipo no encontrado');
        }
        return view('networkinfrastructure::equipment.edit', compact('equipment'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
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

        $updated = $this->equipmentService->updateEquipment($id, $validated);

        if (!$updated) {
            return redirect()->route('network-infrastructure.equipment.index')
                ->with('error', 'Equipo no encontrado');
        }

        return redirect()->route('network-infrastructure.equipment.index')
            ->with('success', 'Equipo actualizado exitosamente');
    }

    public function destroy($id)
    {
        $deleted = $this->equipmentService->deleteEquipment($id);

        if (!$deleted) {
            return redirect()->route('network-infrastructure.equipment.index')
                ->with('error', 'Equipo no encontrado');
        }

        return redirect()->route('network-infrastructure.equipment.index')
            ->with('success', 'Equipo eliminado exitosamente');
    }
}
