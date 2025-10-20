<?php

namespace Modules\Inventory\Services;

use Modules\Inventory\Repositories\Contracts\EquipmentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class EquipmentService
{
    protected $equipmentRepository;

    public function __construct(EquipmentRepositoryInterface $equipmentRepository)
    {
        $this->equipmentRepository = $equipmentRepository;
    }

    public function getAllEquipment()
    {
        return $this->equipmentRepository->all();
    }

    public function getEquipmentById(int $id)
    {
        return $this->equipmentRepository->find($id);
    }

    public function createEquipment(array $data)
    {
        DB::beginTransaction();
        try {
            $equipment = $this->equipmentRepository->create($data);
            DB::commit();
            return $equipment;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateEquipment(int $id, array $data)
    {
        DB::beginTransaction();
        try {
            $equipment = $this->equipmentRepository->update($id, $data);
            DB::commit();
            return $equipment;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteEquipment(int $id)
    {
        DB::beginTransaction();
        try {
            $result = $this->equipmentRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getAvailableEquipment()
    {
        return $this->equipmentRepository->getAvailable();
    }

    public function getLowStockEquipment()
    {
        return $this->equipmentRepository->getLowStock();
    }

    public function getEquipmentByType(string $type)
    {
        return $this->equipmentRepository->getByType($type);
    }

    public function adjustStock(int $id, int $quantity, string $type = 'add')
    {
        DB::beginTransaction();
        try {
            $adjustedQuantity = $type === 'add' ? $quantity : -$quantity;
            $equipment = $this->equipmentRepository->updateStock($id, $adjustedQuantity);

            // Verificar si el stock es negativo
            if ($equipment->current_stock < 0) {
                throw new Exception('Stock insuficiente para realizar esta operación');
            }

            DB::commit();
            return $equipment;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getStockAlerts()
    {
        $lowStock = $this->equipmentRepository->getLowStock();

        return $lowStock->map(function ($equipment) {
            return [
                'id' => $equipment->id,
                'equipment_type' => $equipment->equipment_type,
                'model' => $equipment->model,
                'current_stock' => $equipment->current_stock,
                'minimum_stock' => $equipment->minimum_stock,
                'deficit' => $equipment->minimum_stock - $equipment->current_stock,
                'alert_level' => $this->getAlertLevel($equipment),
            ];
        });
    }

    protected function getAlertLevel($equipment)
    {
        $percentage = ($equipment->current_stock / $equipment->minimum_stock) * 100;

        if ($percentage <= 25) return 'crítico';
        if ($percentage <= 50) return 'alto';
        if ($percentage <= 75) return 'medio';
        return 'bajo';
    }
}
