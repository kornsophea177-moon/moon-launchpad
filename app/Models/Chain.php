<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chain extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'chain_id',
        'symbol',
        'explorer_url',
        'rpc_url',
        'is_testnet',
        'launch_fee',
        'badge_color',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'chain_id' => 'integer',
            'is_testnet' => 'boolean',
            'launch_fee' => 'float',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(Token::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
