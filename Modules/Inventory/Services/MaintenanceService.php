<?php

namespace Modules\Inventory\Services;

use Modules\Inventory\Repositories\Contracts\MaintenanceRepositoryInterface;
use Modules\Inventory\Repositories\Contracts\EquipmentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class MaintenanceService
{
    protected $maintenanceRepository;
    protected $equipmentRepository;

    public function __construct(
        MaintenanceRepositoryInterface $maintenanceRepository,
        EquipmentRepositoryInterface $equipmentRepository
    ) {
        $this->maintenanceRepository = $maintenanceRepository;
        $this->equipmentRepository = $equipmentRepository;
    }

    public function getAllMaintenances()
    {
        return $this->maintenanceRepository->all();
    }

    public function getMaintenanceById(int $id)
    {
        return $this->maintenanceRepository->find($id);
    }

    public function createMaintenance(array $data)
    {
        DB::beginTransaction();
        try {
            // Verificar que el equipo existe
            $this->equipmentRepository->find($data['equipment_id']);

            $maintenance = $this->maintenanceRepository->create($data);

            // Actualizar el estado del equipo si está programado
            if ($maintenance->status === 'programado') {
                $this->equipmentRepository->update($data['equipment_id'], [
                    'status' => 'en_mantenimiento'
                ]);
            }

            DB::commit();
            return $maintenance;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateMaintenance(int $id, array $data)
    {
        DB::beginTransaction();
        try {
            $maintenance = $this->maintenanceRepository->update($id, $data);
            DB::commit();
            return $maintenance;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteMaintenance(int $id)
    {
        DB::beginTransaction();
        try {
            $result = $this->maintenanceRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getScheduledMaintenances()
    {
        return $this->maintenanceRepository->getScheduled();
    }

    public function getOverdueMaintenances()
    {
        return $this->maintenanceRepository->getOverdue();
    }

    public function getUpcomingMaintenances(int $days = 7)
    {
        return $this->maintenanceRepository->getUpcoming($days);
    }

    public function getMaintenancesByEquipment(int $equipmentId)
    {
        return $this->maintenanceRepository->getByEquipment($equipmentId);
    }

    public function completeMaintenance(int $id, string $result)
    {
        DB::beginTransaction();
        try {
            $maintenance = $this->maintenanceRepository->markAsCompleted($id, $result);

            // Actualizar el estado del equipo a disponible
            $this->equipmentRepository->update($maintenance->equipment_id, [
                'status' => 'disponible'
            ]);

            DB::commit();
            return $maintenance;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function startMaintenance(int $id)
    {
        DB::beginTransaction();
        try {
            $maintenance = $this->maintenanceRepository->update($id, [
                'status' => 'en_proceso'
            ]);

            DB::commit();
            return $maintenance;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function cancelMaintenance(int $id, string $reason = null)
    {
        DB::beginTransaction();
        try {
            $maintenance = $this->maintenanceRepository->find($id);

            $this->maintenanceRepository->update($id, [
                'status' => 'cancelado',
                'observations' => $reason ? $maintenance->observations . "\n\nMotivo de cancelación: " . $reason : $maintenance->observations
            ]);

            // Actualizar el estado del equipo a disponible
            $this->equipmentRepository->update($maintenance->equipment_id, [
                'status' => 'disponible'
            ]);

            DB::commit();
            return $maintenance;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getMaintenanceStatistics()
    {
        $all = $this->maintenanceRepository->all();

        return [
            'total' => $all->count(),
            'scheduled' => $all->where('status', 'programado')->count(),
            'in_progress' => $all->where('status', 'en_proceso')->count(),
            'completed' => $all->where('status', 'completado')->count(),
            'cancelled' => $all->where('status', 'cancelado')->count(),
            'overdue' => $this->maintenanceRepository->getOverdue()->count(),
            'upcoming_7_days' => $this->maintenanceRepository->getUpcoming(7)->count(),
        ];
    }
}
