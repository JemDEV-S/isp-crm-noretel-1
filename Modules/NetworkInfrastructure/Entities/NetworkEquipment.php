<?php

namespace Modules\NetworkInfrastructure\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NetworkEquipment extends Model
{
    use HasFactory;

    protected $table = 'network_equipment';

    protected $fillable = [
        'node_id',
        'type',
        'model',
        'ip',
        'mac_address',
        'total_ports',
        'used_ports',
        'status',
        'firmware_version',
        'configuration',
        'last_maintenance'
    ];

    protected $casts = [
        'total_ports' => 'integer',
        'used_ports' => 'integer',
        'last_maintenance' => 'datetime',
    ];

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }

    public function networkMonitoring(): HasMany
    {
        return $this->hasMany(NetworkMonitoring::class);
    }

    public function networkAlerts(): HasMany
    {
        return $this->hasMany(NetworkAlert::class);
    }

    protected static function newFactory()
    {
        return \Modules\NetworkInfrastructure\Database\factories\NetworkEquipmentFactory::new();
    }
}
