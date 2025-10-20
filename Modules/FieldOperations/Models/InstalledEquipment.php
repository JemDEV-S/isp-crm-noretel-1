<?php

namespace Modules\FieldOperations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstalledEquipment extends Model
{
    use HasFactory;

    protected $table = 'installed_equipment';

    protected $fillable = [
        'installation_id',
        'equipment_id',
        'serial',
        'mac_address',
        'status',
    ];

    /**
     * Get the installation for this equipment
     */
    public function installation(): BelongsTo
    {
        return $this->belongsTo(Installation::class);
    }

    /**
     * Get the equipment details
     */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(\Modules\Inventory\Models\Equipment::class);
    }

    /**
     * Scope for active equipment
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope by serial number
     */
    public function scopeBySerial($query, string $serial)
    {
        return $query->where('serial', $serial);
    }
}
