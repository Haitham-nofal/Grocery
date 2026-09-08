<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmartListItem extends Model
{
    protected $fillable = [
        'smart_list_id',
        'product_id',
        'quantity',
    ];
    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }

    public function smartList(): BelongsTo
    {
        return $this->belongsTo(SmartList::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
