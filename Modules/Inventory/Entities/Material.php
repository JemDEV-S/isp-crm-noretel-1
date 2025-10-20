<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'unit_of_measure',
        'current_stock',
        'minimum_stock',
        'cost',
    ];

    protected $casts = [
        'current_stock' => 'integer',
        'minimum_stock' => 'integer',
        'cost' => 'decimal:2',
    ];

    /**
     * Scope para materiales con stock bajo
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('current_stock', '<=', 'minimum_stock');
    }

    /**
     * Scope para buscar por tipo
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Verifica si el material tiene stock bajo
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

    /**
     * Calcula el valor total del inventario para este material
     */
    public function getTotalValueAttribute(): float
    {
        return $this->current_stock * $this->cost;
    }
}
