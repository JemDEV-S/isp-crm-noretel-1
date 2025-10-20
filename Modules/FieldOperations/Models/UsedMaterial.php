<?php

namespace Modules\FieldOperations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsedMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'installation_id',
        'material_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    /**
     * Get the installation for this material
     */
    public function installation(): BelongsTo
    {
        return $this->belongsTo(Installation::class);
    }

    /**
     * Get the material details
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(\Modules\Inventory\Models\Material::class);
    }
}
