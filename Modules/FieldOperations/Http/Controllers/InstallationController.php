<?php

namespace Modules\FieldOperations\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FieldOperations\Services\InstallationService;
use Modules\FieldOperations\Services\RouteService;
use Modules\FieldOperations\Http\Requests\StoreInstallationRequest;
use Modules\FieldOperations\Http\Requests\UpdateInstallationRequest;

class InstallationController extends Controller
{
    public function __construct(
        protected InstallationService $installationService,
        protected RouteService $routeService
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'technician_id', 'date_from', 'date_to']);
        $installations = $this->installationService->getAllInstallations(15, $filters);
        $stats = $this->installationService->getStatistics();

        return view('fieldoperations::installations.index', compact('installations', 'stats'));
    }

    public function create()
    {
        // Obtener datos necesarios para el formulario
        $contracts = \Modules\Contract\Entities\Contract::with('customer')->get();
        //$technicians = \Modules\HumanResources\Entities\Employee::where('status', 'active')->get();
        $technicians = collect([
            (object)['id' => 1, 'name' => 'Technician 1', 'first_name' => 'Tech', 'last_name' => 'One'],
            (object)['id' => 2, 'name' => 'Technician 2', 'first_name' => 'Tech', 'last_name' => 'Two'],
        ]);
        $routes = $this->routeService->getAllRoutes(100);

        return view('fieldoperations::installations.create', compact('contracts', 'technicians', 'routes'));
    }

    public function store(StoreInstallationRequest $request)
    {
        try {
            $this->installationService->createInstallation($request->validated());
            return redirect()->route('field-operations.installations.index')
                ->with('success', 'Instalación creada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear la instalación: ' . $e->getMessage())->withInput();
        }
    }

    public function show(int $id)
    {
        $installation = $this->installationService->getInstallationById($id);
        if (!$installation) {
            return redirect()->route('field-operations.installations.index')
                ->with('error', 'Instalación no encontrada');
        }
        return view('fieldoperations::installations.show', compact('installation'));
    }

    public function edit(int $id)
    {
        $installation = $this->installationService->getInstallationById($id);
        if (!$installation) {
            return redirect()->route('field-operations.installations.index')
                ->with('error', 'Instalación no encontrada');
        }

        $contracts = \Modules\Contracts\Entities\Contract::with('customer')->get();
        $technicians = \Modules\HumanResources\Entities\Employee::where('status', 'active')->get();
        $routes = $this->routeService->getAllRoutes(100);

        return view('fieldoperations::installations.edit', compact('installation', 'contracts', 'technicians', 'routes'));
    }

    public function update(UpdateInstallationRequest $request, int $id)
    {
        try {
            $this->installationService->updateInstallation($id, $request->validated());
            return redirect()->route('field-operations.installations.index')
                ->with('success', 'Instalación actualizada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar la instalación: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->installationService->deleteInstallation($id);
            return redirect()->route('field-operations.installations.index')
                ->with('success', 'Instalación eliminada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar la instalación: ' . $e->getMessage());
        }
    }

    public function start(int $id)
    {
        try {
            $this->installationService->startInstallation($id);
            return back()->with('success', 'Instalación iniciada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al iniciar la instalación: ' . $e->getMessage());
        }
    }

    public function cancel(Request $request, int $id)
    {
        try {
            $reason = $request->get('reason', '');
            $this->installationService->cancelInstallation($id, $reason);
            return redirect()->route('field-operations.installations.index')
                ->with('success', 'Instalación cancelada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cancelar la instalación: ' . $e->getMessage());
        }
    }
}
