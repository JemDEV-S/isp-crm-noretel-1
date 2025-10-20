<?php

namespace Modules\FieldOperations\Services;

use Modules\FieldOperations\Models\Route;
use Modules\FieldOperations\Repositories\RouteRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RouteService
{
    public function __construct(
        protected RouteRepository $routeRepository
    ) {
    }

    /**
     * Get all routes with pagination
     */
    public function getAllRoutes(int $perPage = 15): LengthAwarePaginator
    {
        return $this->routeRepository->paginate($perPage);
    }

    /**
     * Get route by ID
     */
    public function getRouteById(int $id): ?Route
    {
        return $this->routeRepository->find($id);
    }

    /**
     * Create new route
     */
    public function createRoute(array $data): Route
    {
        DB::beginTransaction();
        try {
            $route = $this->routeRepository->create($data);

            DB::commit();
            return $route;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update route
     */
    public function updateRoute(int $id, array $data): Route
    {
        DB::beginTransaction();
        try {
            $route = $this->routeRepository->find($id);
            if (!$route) {
                throw new \Exception('Route not found');
            }

            $this->routeRepository->update($route, $data);

            DB::commit();
            return $route->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete route
     */
    public function deleteRoute(int $id): bool
    {
        DB::beginTransaction();
        try {
            $route = $this->routeRepository->find($id);
            if (!$route) {
                throw new \Exception('Route not found');
            }

            // Check if route has installations
            if ($route->installations()->exists()) {
                throw new \Exception('Cannot delete route with existing installations');
            }

            $result = $this->routeRepository->delete($route);

            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get routes by zone
     */
    public function getRoutesByZone(string $zone): Collection
    {
        return $this->routeRepository->getByZone($zone);
    }

    /**
     * Get routes by date
     */
    public function getRoutesByDate($date): Collection
    {
        return $this->routeRepository->getByDate($date);
    }

    /**
     * Get pending routes
     */
    public function getPendingRoutes(): Collection
    {
        return $this->routeRepository->getPending();
    }

    /**
     * Update route status
     */
    public function updateRouteStatus(int $id, string $status): Route
    {
        return $this->updateRoute($id, ['status' => $status]);
    }

    /**
     * Get routes by date range
     */
    public function getRoutesByDateRange($startDate, $endDate): Collection
    {
        return $this->routeRepository->getByDateRange($startDate, $endDate);
    }

    /**
     * Optimize routes for a specific date and zone
     */
    public function optimizeRoutes($date, string $zone): Collection
    {
        // Get all installations for the date and zone
        $routes = $this->routeRepository->getByDate($date)
            ->where('zone', $zone)
            ->sortBy('order');

        // Here you can implement route optimization logic
        // For example, using GPS coordinates to minimize travel distance

        return $routes;
    }
}
