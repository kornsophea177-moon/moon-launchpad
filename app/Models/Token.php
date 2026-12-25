<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Token extends Model
{
    protected $fillable = [
        'user_id',
        'chain_id',
        'name',
        'symbol',
        'slug',
        'description',
        'logo_url',
        'logo_gradient',
        'total_supply',
        'decimals',
        'token_type',
        'is_mintable',
        'is_burnable',
        'is_pausable',
        'has_max_tx',
        'has_max_wallet',
        'max_tx_bps',
        'max_wallet_bps',
        'buy_tax_bps',
        'sell_tax_bps',
        'marketing_wallet',
        'website',
        'twitter',
        'telegram',
        'discord',
        'status',
        'deployment_mode',
        'contract_address',
        'tx_hash',
        'deployer_wallet',
        'solidity_source',
        'deployed_at',
        'launched_at',
        'initial_price_usd',
        'current_price_usd',
        'price_change_24h',
        'market_cap_usd',
        'liquidity_usd',
        'volume_24h_usd',
        'holders_count',
        'launch_score',
        'is_featured',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'decimals' => 'integer',
            'is_mintable' => 'boolean',
            'is_burnable' => 'boolean',
            'is_pausable' => 'boolean',
            'has_max_tx' => 'boolean',
            'has_max_wallet' => 'boolean',
            'max_tx_bps' => 'integer',
            'max_wallet_bps' => 'integer',
            'buy_tax_bps' => 'integer',
            'sell_tax_bps' => 'integer',
            'deployed_at' => 'datetime',
            'launched_at' => 'datetime',
            'initial_price_usd' => 'float',
            'current_price_usd' => 'float',
            'price_change_24h' => 'float',
            'market_cap_usd' => 'float',
            'liquidity_usd' => 'float',
            'volume_24h_usd' => 'float',
            'holders_count' => 'integer',
            'launch_score' => 'integer',
            'is_featured' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chain(): BelongsTo
    {
        return $this->belongsTo(Chain::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(TokenAllocation::class);
    }

    public function launchPools(): HasMany
    {
        return $this->hasMany(LaunchPool::class);
    }

    public function activePool(): HasOne
    {
        return $this->hasOne(LaunchPool::class)->latestOfMany();
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }
}
