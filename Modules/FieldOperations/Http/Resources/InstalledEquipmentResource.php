<?php

namespace Modules\FieldOperations\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstalledEquipmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'installation_id' => $this->installation_id,
            'equipment_id' => $this->equipment_id,
            'serial' => $this->serial,
            'mac_address' => $this->mac_address,
            'status' => $this->status,
            'equipment' => $this->whenLoaded('equipment', function () {
                return [
                    'id' => $this->equipment->id,
                    'equipment_type' => $this->equipment->equipment_type,
                    'model' => $this->equipment->model,
                ];
            }),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
