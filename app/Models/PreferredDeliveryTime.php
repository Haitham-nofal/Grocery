<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'preferred_time'])]
class PreferredDeliveryTime extends Model
{
    protected $table = 'preferred_delivery_time';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
