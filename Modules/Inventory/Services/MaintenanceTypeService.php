<?php

namespace Modules\Inventory\Services;

use Modules\Inventory\Repositories\Contracts\MaintenanceTypeRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class MaintenanceTypeService
{
    protected $maintenanceTypeRepository;

    public function __construct(MaintenanceTypeRepositoryInterface $maintenanceTypeRepository)
    {
        $this->maintenanceTypeRepository = $maintenanceTypeRepository;
    }

    public function getAllMaintenanceTypes()
    {
        return $this->maintenanceTypeRepository->all();
    }

    public function getMaintenanceTypeById(int $id)
    {
        return $this->maintenanceTypeRepository->find($id);
    }

    public function createMaintenanceType(array $data)
    {
        DB::beginTransaction();
        try {
            $type = $this->maintenanceTypeRepository->create($data);
            DB::commit();
            return $type;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateMaintenanceType(int $id, array $data)
    {
        DB::beginTransaction();
        try {
            $type = $this->maintenanceTypeRepository->update($id, $data);
            DB::commit();
            return $type;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteMaintenanceType(int $id)
    {
        DB::beginTransaction();
        try {
            $result = $this->maintenanceTypeRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getActiveMaintenanceTypes()
    {
        return $this->maintenanceTypeRepository->getActive();
    }
}
