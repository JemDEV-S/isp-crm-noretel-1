<?php

namespace Modules\Inventory\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EquipmentResource extends JsonResource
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
            'equipment_type' => $this->equipment_type,
            'model' => $this->model,
            'status' => $this->status,
            'current_stock' => $this->current_stock,
            'minimum_stock' => $this->minimum_stock,
            'location' => $this->location,
            'has_low_stock' => $this->hasLowStock(),
            'has_stock' => $this->hasStock(),
            'maintenances_count' => $this->whenLoaded('maintenances', function () {
                return $this->maintenances->count();
            }),
            'maintenances' => MaintenanceResource::collection($this->whenLoaded('maintenances')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
