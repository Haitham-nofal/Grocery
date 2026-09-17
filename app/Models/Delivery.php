<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable=['order_id', 'user_id', 'type', 'status', 'eta', 'current_lat', 'current_lng'];
    protected function casts(): array
    {
        return ['eta' => 'datetime', 'current_lat' => 'decimal:7', 'current_lng' => 'decimal:7'];
        }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
