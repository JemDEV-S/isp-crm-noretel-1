<?php

namespace Modules\FieldOperations\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RouteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->date->format('Y-m-d'),
            'zone' => $this->zone,
            'order' => $this->order,
            'start_coordinates' => $this->start_coordinates,
            'end_coordinates' => $this->end_coordinates,
            'status' => $this->status,
            'installations_count' => $this->whenCounted('installations'),
            'installations' => InstallationResource::collection($this->whenLoaded('installations')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
