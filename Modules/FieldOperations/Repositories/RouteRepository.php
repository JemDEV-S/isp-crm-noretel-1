<?php

namespace Modules\FieldOperations\Repositories;

use Modules\FieldOperations\Models\Route;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class RouteRepository
{
    public function __construct(protected Route $model)
    {
    }

    /**
     * Get all routes with pagination
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->orderBy('date', 'desc')->paginate($perPage);
    }

    /**
     * Find route by ID
     */
    public function find(int $id): ?Route
    {
        return $this->model->with(['installations'])->find($id);
    }

    /**
     * Create new route
     */
    public function create(array $data): Route
    {
        return $this->model->create($data);
    }

    /**
     * Update route
     */
    public function update(Route $route, array $data): bool
    {
        return $route->update($data);
    }

    /**
     * Delete route
     */
    public function delete(Route $route): bool
    {
        return $route->delete();
    }

    /**
     * Get routes by zone
     */
    public function getByZone(string $zone): Collection
    {
        return $this->model->byZone($zone)->get();
    }

    /**
     * Get routes by date
     */
    public function getByDate($date): Collection
    {
        return $this->model->byDate($date)->with(['installations'])->get();
    }

    /**
     * Get pending routes
     */
    public function getPending(): Collection
    {
        return $this->model->pending()->get();
    }

    /**
     * Get routes by status
     */
    public function getByStatus(string $status): Collection
    {
        return $this->model->where('status', $status)->get();
    }

    /**
     * Get routes by date range
     */
    public function getByDateRange($startDate, $endDate): Collection
    {
        return $this->model->whereBetween('date', [$startDate, $endDate])->get();
    }
}
