<?php

namespace Modules\FieldOperations\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstallationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'contract_id' => $this->contract_id,
            'technician_id' => $this->technician_id,
            'route_id' => $this->route_id,
            'scheduled_date' => $this->scheduled_date?->toIso8601String(),
            'completed_date' => $this->completed_date?->toIso8601String(),
            'status' => $this->status,
            'notes' => $this->notes,
            'has_signature' => !empty($this->customer_signature),
            'contract' => $this->whenLoaded('contract', function () {
                return [
                    'id' => $this->contract->id,
                    'customer' => $this->whenLoaded('contract.customer', function () {
                        return [
                            'id' => $this->contract->customer->id,
                            'first_name' => $this->contract->customer->first_name,
                            'last_name' => $this->contract->customer->last_name,
                            'phone' => $this->contract->customer->phone,
                            'email' => $this->contract->customer->email,
                        ];
                    }),
                ];
            }),
            'technician' => $this->whenLoaded('technician', function () {
                return [
                    'id' => $this->technician->id,
                    'first_name' => $this->technician->first_name,
                    'last_name' => $this->technician->last_name,
                    'position' => $this->technician->position,
                ];
            }),
            'route' => new RouteResource($this->whenLoaded('route')),
            'installed_equipment' => InstalledEquipmentResource::collection($this->whenLoaded('installedEquipment')),
            'used_materials' => UsedMaterialResource::collection($this->whenLoaded('usedMaterials')),
            'photos' => InstallationPhotoResource::collection($this->whenLoaded('photos')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
