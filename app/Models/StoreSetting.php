<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'store_tagline',
        'store_email',
        'store_phone',
        'store_address',
        'currency',
        'timezone',
        'operating_hours',
        'standard_delivery_fee',
        'priority_delivery_fee',
        'free_delivery_threshold',
        'priority_max_minutes',
        'out_of_stock_alerts',
        'email_notifications',
        'sms_notifications',
        'push_notifications',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'standard_delivery_fee' => 'decimal:2',
            'priority_delivery_fee' => 'decimal:2',
            'free_delivery_threshold' => 'decimal:2',
            'priority_max_minutes' => 'integer',
            'out_of_stock_alerts' => 'boolean',
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'push_notifications' => 'boolean',
        ];
    }
}
