<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'flat_id',
        'name',
        'phone',
        'email',
        'move_in_date',
        'monthly_rent',
        'deposit',
        'id_proof_url',
    ];

    protected function casts(): array
    {
        return [
            'move_in_date' => 'date',
            'monthly_rent' => 'decimal:2',
            'deposit' => 'decimal:2',
        ];
    }

    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }
}
