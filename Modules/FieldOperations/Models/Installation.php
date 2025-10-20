<?php

namespace Modules\FieldOperations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Installation extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'technician_id',
        'route_id',
        'scheduled_date',
        'completed_date',
        'status',
        'notes',
        'customer_signature',
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'completed_date' => 'datetime',
    ];

    /**
     * Get the contract for this installation
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(\Modules\Contracts\Models\Contract::class);
    }

    /**
     * Get the technician assigned to this installation
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(\Modules\HumanResources\Models\Employee::class, 'technician_id');
    }

    /**
     * Get the route for this installation
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Get all installed equipment for this installation
     */
    public function installedEquipment(): HasMany
    {
        return $this->hasMany(InstalledEquipment::class);
    }

    /**
     * Get all used materials for this installation
     */
    public function usedMaterials(): HasMany
    {
        return $this->hasMany(UsedMaterial::class);
    }

    /**
     * Get all photos for this installation
     */
    public function photos(): HasMany
    {
        return $this->hasMany(InstallationPhoto::class);
    }

    /**
     * Scope for scheduled installations
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Scope for completed installations
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for installations by technician
     */
    public function scopeByTechnician($query, int $technicianId)
    {
        return $query->where('technician_id', $technicianId);
    }

    /**
     * Scope for installations by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('scheduled_date', [$startDate, $endDate]);
    }

    /**
     * Check if installation is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if installation is in progress
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }
}
