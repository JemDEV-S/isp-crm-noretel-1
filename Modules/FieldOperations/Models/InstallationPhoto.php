<?php

namespace Modules\FieldOperations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class InstallationPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'installation_id',
        'file_path',
        'description',
    ];

    /**
     * Get the installation for this photo
     */
    public function installation(): BelongsTo
    {
        return $this->belongsTo(Installation::class);
    }

    /**
     * Get the full URL for the photo
     */
    public function getUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    /**
     * Delete the photo file when the model is deleted
     */
    protected static function booted()
    {
        static::deleting(function ($photo) {
            if (Storage::exists($photo->file_path)) {
                Storage::delete($photo->file_path);
            }
        });
    }
}
