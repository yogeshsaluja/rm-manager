<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    protected $fillable = [
        'name',
        'address',
    ];

    public function flats(): HasMany
    {
        return $this->hasMany(Flat::class);
    }
}
