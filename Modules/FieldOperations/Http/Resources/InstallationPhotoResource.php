<?php

namespace Modules\FieldOperations\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstallationPhotoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'installation_id' => $this->installation_id,
            'file_path' => $this->file_path,
            'url' => $this->url,
            'description' => $this->description,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
