<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['chat_id', 'sender_type', 'message'])]
class ChatMessage extends Model
{
    const UPDATED_AT = null;

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }
}
