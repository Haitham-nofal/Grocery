<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['image', 'title', 'body', 'link', 'is_active'])]
class Slider extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
