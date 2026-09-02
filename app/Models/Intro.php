<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['image', 'title', 'body', 'is_active'])]
class Intro extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
