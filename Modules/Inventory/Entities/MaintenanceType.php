<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaintenanceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'frequency',
        'checklist',
    ];

    protected $casts = [
        'checklist' => 'array',
        'frequency' => 'integer',
    ];

    /**
     * Relación: Un tipo de mantenimiento puede tener muchos mantenimientos
     */
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    /**
     * Scope para tipos de mantenimiento activos (usados recientemente)
     */
    public function scopeActive($query)
    {
        return $query->whereHas('maintenances');
    }
}
