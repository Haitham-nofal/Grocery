<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSlot extends Model
{
    
protected $fillable = ['name','start','end','default'];


  public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }
}
