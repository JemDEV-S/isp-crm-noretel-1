<?php

namespace Modules\FieldOperations\Services;

use Modules\FieldOperations\Models\Installation;
use Modules\FieldOperations\Repositories\InstallationRepository;
use Modules\FieldOperations\Repositories\InstalledEquipmentRepository;
use Modules\FieldOperations\Repositories\UsedMaterialRepository;
use Modules\FieldOperations\Repositories\InstallationPhotoRepository;
use Modules\FieldOperations\Events\InstallationCreated;
use Modules\FieldOperations\Events\InstallationCompleted;
use Modules\FieldOperations\Events\InstallationStarted;
use Modules\FieldOperations\Events\InstallationCancelled;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InstallationService
{
    public function __construct(
        protected InstallationRepository $installationRepository,
        protected InstalledEquipmentRepository $equipmentRepository,
        protected UsedMaterialRepository $materialRepository,
        protected InstallationPhotoRepository $photoRepository
    ) {
    }

    /**
     * Get all installations with pagination
     */
    public function getAllInstallations(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->installationRepository->paginate($perPage, $filters);
    }

    /**
     * Get installation by ID
     */
    public function getInstallationById(int $id): ?Installation
    {
        return $this->installationRepository->find($id);
    }

    /**
     * Create new installation
     */
    public function createInstallation(array $data): Installation
    {
        DB::beginTransaction();
        try {
            $installation = $this->installationRepository->create([
                'contract_id' => $data['contract_id'],
                'technician_id' => $data['technician_id'],
                'route_id' => $data['route_id'] ?? null,
                'scheduled_date' => $data['scheduled_date'],
                'status' => $data['status'] ?? 'scheduled',
                'notes' => $data['notes'] ?? null,
            ]);

            // Dispatch event
            event(new InstallationCreated($installation));

            DB::commit();
            return $installation;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update installation
     */
    public function updateInstallation(int $id, array $data): Installation
    {
        DB::beginTransaction();
        try {
            $installation = $this->installationRepository->find($id);
            if (!$installation) {
                throw new \Exception('Installation not found');
            }

            $this->installationRepository->update($installation, $data);

            DB::commit();
            return $installation->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete installation
     */
    public function deleteInstallation(int $id): bool
    {
        DB::beginTransaction();
        try {
            $installation = $this->installationRepository->find($id);
            if (!$installation) {
                throw new \Exception('Installation not found');
            }

            // Delete associated photos from storage
            foreach ($installation->photos as $photo) {
                $this->photoRepository->delete($photo);
            }

            $result = $this->installationRepository->delete($installation);

            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Add equipment to installation
     */
    public function addEquipment(int $installationId, array $equipmentData): Installation
    {
        DB::beginTransaction();
        try {
            $installation = $this->installationRepository->find($installationId);
            if (!$installation) {
                throw new \Exception('Installation not found');
            }

            foreach ($equipmentData as $equipment) {
                $this->equipmentRepository->create([
                    'installation_id' => $installationId,
                    'equipment_id' => $equipment['equipment_id'],
                    'serial' => $equipment['serial'],
                    'mac_address' => $equipment['mac_address'] ?? null,
                    'status' => $equipment['status'] ?? 'installed',
                ]);
            }

            DB::commit();
            return $installation->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Add materials to installation
     */
    public function addMaterials(int $installationId, array $materialsData): Installation
    {
        DB::beginTransaction();
        try {
            $installation = $this->installationRepository->find($installationId);
            if (!$installation) {
                throw new \Exception('Installation not found');
            }

            foreach ($materialsData as $material) {
                $this->materialRepository->create([
                    'installation_id' => $installationId,
                    'material_id' => $material['material_id'],
                    'quantity' => $material['quantity'],
                ]);
            }

            DB::commit();
            return $installation->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Add photo to installation
     */
    public function addPhoto(int $installationId, $file, ?string $description = null): Installation
    {
        DB::beginTransaction();
        try {
            $installation = $this->installationRepository->find($installationId);
            if (!$installation) {
                throw new \Exception('Installation not found');
            }

            $path = $file->store('installations/photos', 'public');

            $this->photoRepository->create([
                'installation_id' => $installationId,
                'file_path' => $path,
                'description' => $description,
            ]);

            DB::commit();
            return $installation->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Complete installation
     */
    public function completeInstallation(int $id, array $data): Installation
    {
        DB::beginTransaction();
        try {
            $installation = $this->installationRepository->find($id);
            if (!$installation) {
                throw new \Exception('Installation not found');
            }

            if ($installation->status === 'completed') {
                throw new \Exception('Installation is already completed');
            }

            $updateData = [
                'status' => 'completed',
                'completed_date' => now(),
                'notes' => $data['notes'] ?? $installation->notes,
                'customer_signature' => $data['customer_signature'] ?? null,
            ];

            $this->installationRepository->update($installation, $updateData);

            // Add equipment if provided
            if (!empty($data['equipment'])) {
                $this->addEquipment($id, $data['equipment']);
            }

            // Add materials if provided
            if (!empty($data['materials'])) {
                $this->addMaterials($id, $data['materials']);
            }

            // Dispatch event
            event(new InstallationCompleted($installation->fresh()));

            DB::commit();
            return $installation->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Start installation
     */
    public function startInstallation(int $id): Installation
    {
        $installation = $this->updateInstallation($id, ['status' => 'in_progress']);

        // Dispatch event
        event(new InstallationStarted($installation));

        return $installation;
    }

    /**
     * Cancel installation
     */
    public function cancelInstallation(int $id, string $reason): Installation
    {
        $installation = $this->updateInstallation($id, [
            'status' => 'cancelled',
            'notes' => $reason,
        ]);

        // Dispatch event
        event(new InstallationCancelled($installation, $reason));

        return $installation;
    }

    /**
     * Reschedule installation
     */
    public function rescheduleInstallation(int $id, $newDate): Installation
    {
        return $this->updateInstallation($id, [
            'status' => 'rescheduled',
            'scheduled_date' => $newDate,
        ]);
    }

    /**
     * Get installations by technician
     */
    public function getInstallationsByTechnician(int $technicianId): Collection
    {
        return $this->installationRepository->getByTechnician($technicianId);
    }

    /**
     * Get today's installations for technician
     */
    public function getTodayInstallationsByTechnician(int $technicianId): Collection
    {
        return $this->installationRepository->getTodayByTechnician($technicianId);
    }

    /**
     * Get installations by contract
     */
    public function getInstallationsByContract(int $contractId): Collection
    {
        return $this->installationRepository->getByContract($contractId);
    }

    /**
     * Get installations by date range
     */
    public function getInstallationsByDateRange($startDate, $endDate): Collection
    {
        return $this->installationRepository->getByDateRange($startDate, $endDate);
    }

    /**
     * Get installation statistics
     */
    public function getStatistics(): array
    {
        return [
            'scheduled' => $this->installationRepository->countByStatus('scheduled'),
            'in_progress' => $this->installationRepository->countByStatus('in_progress'),
            'completed' => $this->installationRepository->countByStatus('completed'),
            'cancelled' => $this->installationRepository->countByStatus('cancelled'),
            'rescheduled' => $this->installationRepository->countByStatus('rescheduled'),
        ];
    }
}
