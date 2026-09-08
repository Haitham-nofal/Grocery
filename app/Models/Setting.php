<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setting extends Model
{
    protected $fillable = [
        'user_id',
        'language',
        'mode',
        'order_updated',
        'promotional_email',
        'nutrition_insights',
        'price_alerts',
    ];


       public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
}
