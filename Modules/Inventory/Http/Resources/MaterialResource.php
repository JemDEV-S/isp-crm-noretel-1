<?php

namespace Modules\Inventory\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MaterialResource extends JsonResource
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
            'name' => $this->name,
            'type' => $this->type,
            'unit_of_measure' => $this->unit_of_measure,
            'current_stock' => $this->current_stock,
            'minimum_stock' => $this->minimum_stock,
            'cost' => (float) $this->cost,
            'total_value' => $this->total_value,
            'has_low_stock' => $this->hasLowStock(),
            'has_stock' => $this->hasStock(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
