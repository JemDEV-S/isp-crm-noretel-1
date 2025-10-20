<?php

namespace Modules\NetworkInfrastructure\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NetworkMetric extends Model
{
    use HasFactory;

    protected $fillable = [
        'monitoring_id',
        'name',
        'metric_type',
        'value',
        'unit'
    ];

    protected $casts = [
        'value' => 'decimal:4',
    ];

    public function monitoring(): BelongsTo
    {
        return $this->belongsTo(NetworkMonitoring::class, 'monitoring_id');
    }

    protected static function newFactory()
    {
        return \Modules\NetworkInfrastructure\Database\factories\NetworkMetricFactory::new();
    }
}
