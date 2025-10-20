<?php

namespace Modules\Inventory\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Maintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'maintenance_type_id',
        'scheduled_date',
        'completed_date',
        'status',
        'observations',
        'result',
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'completed_date' => 'datetime',
    ];

    /**
     * Relación: Un mantenimiento pertenece a un equipo
     */
    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    /**
     * Relación: Un mantenimiento pertenece a un tipo de mantenimiento
     */
    public function maintenanceType()
    {
        return $this->belongsTo(MaintenanceType::class);
    }

    /**
     * Scope para mantenimientos programados
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'programado');
    }

    /**
     * Scope para mantenimientos en proceso
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'en_proceso');
    }

    /**
     * Scope para mantenimientos completados
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completado');
    }

    /**
     * Scope para mantenimientos vencidos
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'programado')
                     ->where('scheduled_date', '<', now());
    }

    /**
     * Scope para mantenimientos próximos (en los próximos N días)
     */
    public function scopeUpcoming($query, $days = 7)
    {
        return $query->where('status', 'programado')
                     ->whereBetween('scheduled_date', [now(), now()->addDays($days)]);
    }

    /**
     * Verifica si el mantenimiento está vencido
     */
    public function isOverdue(): bool
    {
        return $this->status === 'programado' && $this->scheduled_date < now();
    }

    /**
     * Marca el mantenimiento como completado
     */
    public function markAsCompleted($result = null)
    {
        $this->update([
            'status' => 'completado',
            'completed_date' => now(),
            'result' => $result ?? $this->result,
        ]);
    }
}
