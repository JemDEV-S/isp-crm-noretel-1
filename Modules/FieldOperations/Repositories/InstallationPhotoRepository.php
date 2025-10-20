<?php

namespace Modules\FieldOperations\Repositories;

use Modules\FieldOperations\Models\InstallationPhoto;
use Illuminate\Database\Eloquent\Collection;

class InstallationPhotoRepository
{
    public function __construct(protected InstallationPhoto $model)
    {
    }

    /**
     * Find photo by ID
     */
    public function find(int $id): ?InstallationPhoto
    {
        return $this->model->with(['installation'])->find($id);
    }

    /**
     * Create new photo
     */
    public function create(array $data): InstallationPhoto
    {
        return $this->model->create($data);
    }

    /**
     * Update photo
     */
    public function update(InstallationPhoto $photo, array $data): bool
    {
        return $photo->update($data);
    }

    /**
     * Delete photo
     */
    public function delete(InstallationPhoto $photo): bool
    {
        return $photo->delete();
    }

    /**
     * Get photos by installation
     */
    public function getByInstallation(int $installationId): Collection
    {
        return $this->model->where('installation_id', $installationId)->get();
    }

    /**
     * Bulk create photos
     */
    public function bulkCreate(array $photosData): bool
    {
        return $this->model->insert($photosData);
    }

    /**
     * Count photos by installation
     */
    public function countByInstallation(int $installationId): int
    {
        return $this->model->where('installation_id', $installationId)->count();
    }
}
