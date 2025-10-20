<?php

namespace Modules\Inventory\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MaintenanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'equipment_id' => $this->equipment_id,
            'equipment' => new EquipmentResource($this->whenLoaded('equipment')),
            'maintenance_type_id' => $this->maintenance_type_id,
            'maintenance_type' => new MaintenanceTypeResource($this->whenLoaded('maintenanceType')),
            'scheduled_date' => $this->scheduled_date?->toISOString(),
            'completed_date' => $this->completed_date?->toISOString(),
            'status' => $this->status,
            'observations' => $this->observations,
            'result' => $this->result,
            'is_overdue' => $this->isOverdue(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
