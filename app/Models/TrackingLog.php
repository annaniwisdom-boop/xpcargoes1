<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingLog extends Model
{
    protected $fillable = [
        'package_id',
        'status',
        'location',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
