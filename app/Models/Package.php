<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'tracking_code',
        'length',
        'width',
        'height',
        'type_of_goods',
        'origin_location',
        'current_location',
        'delivery_mode',
        'fees_paid',
        'status',
    ];

    protected $casts = [
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'fees_paid' => 'decimal:2',
    ];

    public function trackingLogs(): HasMany
    {
        return $this->hasMany(TrackingLog::class);
    }

    public static function generateTrackingCode(): string
    {
        $prefix = 'XPCARGOES_';
        $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
        return $prefix . $random;
    }
}
