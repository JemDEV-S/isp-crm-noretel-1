<?php

namespace Modules\FieldOperations\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FieldOperations\Services\RouteService;
use Modules\FieldOperations\Http\Requests\StoreRouteRequest;
use Modules\FieldOperations\Http\Requests\UpdateRouteRequest;
use Modules\FieldOperations\Http\Resources\RouteResource;

class RouteController extends Controller
{
    public function __construct(
        protected RouteService $routeService
    ) {
    }

    /**
     * Display a listing of routes
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $routes = $this->routeService->getAllRoutes($perPage);

            return response()->json([
                'success' => true,
                'data' => RouteResource::collection($routes->items()),
                'meta' => [
                    'current_page' => $routes->currentPage(),
                    'last_page' => $routes->lastPage(),
                    'per_page' => $routes->perPage(),
                    'total' => $routes->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las rutas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created route
     */
    public function store(StoreRouteRequest $request): JsonResponse
    {
        try {
            $route = $this->routeService->createRoute($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Ruta creada exitosamente',
                'data' => new RouteResource($route),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la ruta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified route
     */
    public function show(int $id): JsonResponse
    {
        try {
            $route = $this->routeService->getRouteById($id);

            if (!$route) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ruta no encontrada',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new RouteResource($route),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la ruta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified route
     */
    public function update(UpdateRouteRequest $request, int $id): JsonResponse
    {
        try {
            $route = $this->routeService->updateRoute($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Ruta actualizada exitosamente',
                'data' => new RouteResource($route),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la ruta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified route
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->routeService->deleteRoute($id);

            return response()->json([
                'success' => true,
                'message' => 'Ruta eliminada exitosamente',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la ruta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get routes by zone
     */
    public function byZone(string $zone): JsonResponse
    {
        try {
            $routes = $this->routeService->getRoutesByZone($zone);

            return response()->json([
                'success' => true,
                'data' => RouteResource::collection($routes),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las rutas por zona',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get routes by date
     */
    public function byDate(Request $request): JsonResponse
    {
        try {
            $date = $request->get('date');
            $routes = $this->routeService->getRoutesByDate($date);

            return response()->json([
                'success' => true,
                'data' => RouteResource::collection($routes),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las rutas por fecha',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get pending routes
     */
    public function pending(): JsonResponse
    {
        try {
            $routes = $this->routeService->getPendingRoutes();

            return response()->json([
                'success' => true,
                'data' => RouteResource::collection($routes),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las rutas pendientes',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
