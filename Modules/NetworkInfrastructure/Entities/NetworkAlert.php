<?php

namespace Modules\NetworkInfrastructure\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NetworkAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'network_equipment_id',
        'node_id',
        'alert_type',
        'severity',
        'description',
        'alert_date',
        'status',
        'additional_data'
    ];

    protected $casts = [
        'alert_date' => 'datetime',
        'additional_data' => 'array',
    ];

    public function networkEquipment(): BelongsTo
    {
        return $this->belongsTo(NetworkEquipment::class);
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }

    protected static function newFactory()
    {
        return \Modules\NetworkInfrastructure\Database\factories\NetworkAlertFactory::new();
    }
}
