<?php

namespace Modules\NetworkInfrastructure\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Node extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'coordinates',
        'total_capacity',
        'used_capacity',
        'status',
        'connection_type',
        'node_type',
        'technical_configuration'
    ];

    protected $casts = [
        'total_capacity' => 'integer',
        'used_capacity' => 'integer',
    ];

    public function networkEquipment(): HasMany
    {
        return $this->hasMany(NetworkEquipment::class);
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
        return \Modules\NetworkInfrastructure\Database\factories\NodeFactory::new();
    }
}
