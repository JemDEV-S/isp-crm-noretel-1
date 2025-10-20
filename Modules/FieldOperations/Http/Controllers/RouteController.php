<?php

namespace Modules\FieldOperations\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FieldOperations\Services\RouteService;
use Modules\FieldOperations\Http\Requests\StoreRouteRequest;
use Modules\FieldOperations\Http\Requests\UpdateRouteRequest;

class RouteController extends Controller
{
    public function __construct(
        protected RouteService $routeService
    ) {
    }

    public function index()
    {
        $routes = $this->routeService->getAllRoutes();
        return view('fieldoperations::routes.index', compact('routes'));
    }

    public function create()
    {
        return view('fieldoperations::routes.create');
    }

    public function store(StoreRouteRequest $request)
    {
        try {
            $this->routeService->createRoute($request->validated());
            return redirect()->route('field-operations.routes.index')
                ->with('success', 'Ruta creada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear la ruta: ' . $e->getMessage())->withInput();
        }
    }

    public function show(int $id)
    {
        $route = $this->routeService->getRouteById($id);
        if (!$route) {
            return redirect()->route('field-operations.routes.index')
                ->with('error', 'Ruta no encontrada');
        }
        return view('fieldoperations::routes.show', compact('route'));
    }

    public function edit(int $id)
    {
        $route = $this->routeService->getRouteById($id);
        if (!$route) {
            return redirect()->route('field-operations.routes.index')
                ->with('error', 'Ruta no encontrada');
        }
        return view('fieldoperations::routes.edit', compact('route'));
    }

    public function update(UpdateRouteRequest $request, int $id)
    {
        try {
            $this->routeService->updateRoute($id, $request->validated());
            return redirect()->route('field-operations.routes.index')
                ->with('success', 'Ruta actualizada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar la ruta: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->routeService->deleteRoute($id);
            return redirect()->route('field-operations.routes.index')
                ->with('success', 'Ruta eliminada exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar la ruta: ' . $e->getMessage());
        }
    }
}
