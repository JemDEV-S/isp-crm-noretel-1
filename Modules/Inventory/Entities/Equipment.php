<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipment';

    protected $fillable = [
        'equipment_type',
        'model',
        'status',
        'current_stock',
        'minimum_stock',
        'location',
    ];

    protected $casts = [
        'current_stock' => 'integer',
        'minimum_stock' => 'integer',
    ];

    /**
     * Relación: Un equipo puede tener muchos mantenimientos
     */
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    /**
     * Scope para equipos disponibles
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'disponible');
    }

    /**
     * Scope para equipos con stock bajo
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('current_stock', '<=', 'minimum_stock');
    }

    /**
     * Scope para equipos en uso
     */
    public function scopeInUse($query)
    {
        return $query->where('status', 'en_uso');
    }

    /**
     * Scope para equipos que requieren mantenimiento
     */
    public function scopeRequiresMaintenance($query)
    {
        return $query->where('status', 'en_mantenimiento');
    }

    /**
     * Verifica si el equipo tiene stock bajo
     */
    public function hasLowStock(): bool
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    /**
     * Verifica si hay stock disponible
     */
    public function hasStock(): bool
    {
        return $this->current_stock > 0;
    }
}
