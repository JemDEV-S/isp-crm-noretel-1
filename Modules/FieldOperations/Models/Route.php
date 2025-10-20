<?php

namespace Modules\FieldOperations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'zone',
        'order',
        'start_coordinates',
        'end_coordinates',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get all installations for this route
     */
    public function installations(): HasMany
    {
        return $this->hasMany(Installation::class);
    }

    /**
     * Scope for pending routes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for routes by zone
     */
    public function scopeByZone($query, string $zone)
    {
        return $query->where('zone', $zone);
    }

    /**
     * Scope for routes by date
     */
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }
}
