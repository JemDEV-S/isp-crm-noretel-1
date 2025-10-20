<?php

namespace Modules\FieldOperations\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UsedMaterialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'installation_id' => $this->installation_id,
            'material_id' => $this->material_id,
            'quantity' => $this->quantity,
            'material' => $this->whenLoaded('material', function () {
                return [
                    'id' => $this->material->id,
                    'name' => $this->material->name,
                    'type' => $this->material->type,
                    'unit_of_measure' => $this->material->unit_of_measure,
                ];
            }),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
