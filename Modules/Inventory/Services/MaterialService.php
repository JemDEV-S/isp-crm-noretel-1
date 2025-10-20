<?php

namespace Modules\Inventory\Services;

use Modules\Inventory\Repositories\Contracts\MaterialRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class MaterialService
{
    protected $materialRepository;

    public function __construct(MaterialRepositoryInterface $materialRepository)
    {
        $this->materialRepository = $materialRepository;
    }

    public function getAllMaterials()
    {
        return $this->materialRepository->all();
    }

    public function getMaterialById(int $id)
    {
        return $this->materialRepository->find($id);
    }

    public function createMaterial(array $data)
    {
        DB::beginTransaction();
        try {
            $material = $this->materialRepository->create($data);
            DB::commit();
            return $material;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateMaterial(int $id, array $data)
    {
        DB::beginTransaction();
        try {
            $material = $this->materialRepository->update($id, $data);
            DB::commit();
            return $material;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteMaterial(int $id)
    {
        DB::beginTransaction();
        try {
            $result = $this->materialRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getLowStockMaterials()
    {
        return $this->materialRepository->getLowStock();
    }

    public function getMaterialsByType(string $type)
    {
        return $this->materialRepository->getByType($type);
    }

    public function adjustStock(int $id, int $quantity, string $type = 'add')
    {
        DB::beginTransaction();
        try {
            $adjustedQuantity = $type === 'add' ? $quantity : -$quantity;
            $material = $this->materialRepository->updateStock($id, $adjustedQuantity);

            // Verificar si el stock es negativo
            if ($material->current_stock < 0) {
                throw new Exception('Stock insuficiente para realizar esta operación');
            }

            DB::commit();
            return $material;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getStockAlerts()
    {
        $lowStock = $this->materialRepository->getLowStock();

        return $lowStock->map(function ($material) {
            return [
                'id' => $material->id,
                'name' => $material->name,
                'type' => $material->type,
                'current_stock' => $material->current_stock,
                'minimum_stock' => $material->minimum_stock,
                'unit_of_measure' => $material->unit_of_measure,
                'deficit' => $material->minimum_stock - $material->current_stock,
                'estimated_cost' => ($material->minimum_stock - $material->current_stock) * $material->cost,
                'alert_level' => $this->getAlertLevel($material),
            ];
        });
    }

    public function getInventoryValue()
    {
        $materials = $this->materialRepository->all();

        return [
            'total_value' => $materials->sum('total_value'),
            'by_type' => $materials->groupBy('type')->map(function ($items) {
                return [
                    'count' => $items->count(),
                    'total_value' => $items->sum('total_value'),
                ];
            }),
        ];
    }

    protected function getAlertLevel($material)
    {
        if ($material->minimum_stock == 0) return 'sin_configurar';

        $percentage = ($material->current_stock / $material->minimum_stock) * 100;

        if ($percentage <= 25) return 'crítico';
        if ($percentage <= 50) return 'alto';
        if ($percentage <= 75) return 'medio';
        return 'bajo';
    }
}
