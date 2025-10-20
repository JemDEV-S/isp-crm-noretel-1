<?php

namespace Modules\NetworkInfrastructure\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NetworkMonitoring extends Model
{
    use HasFactory;

    protected $table = 'network_monitoring';

    protected $fillable = [
        'network_equipment_id',
        'node_id',
        'measurement_date',
        'monitoring_type',
        'status',
        'collected_data'
    ];

    protected $casts = [
        'measurement_date' => 'datetime',
        'collected_data' => 'array',
    ];

    public function networkEquipment(): BelongsTo
    {
        return $this->belongsTo(NetworkEquipment::class);
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(NetworkMetric::class, 'monitoring_id');
    }

    protected static function newFactory()
    {
        return \Modules\NetworkInfrastructure\Database\factories\NetworkMonitoringFactory::new();
    }
}
