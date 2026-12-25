<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaunchPool extends Model
{
    protected $fillable = [
        'token_id',
        'pool_type',
        'soft_cap',
        'hard_cap',
        'min_contribution',
        'max_contribution',
        'raised_amount',
        'presale_rate',
        'listing_rate',
        'liquidity_percent',
        'lock_days',
        'starts_at',
        'ends_at',
        'status',
        'participants_count',
    ];

    protected $appends = ['progress_percent'];

    protected function casts(): array
    {
        return [
            'soft_cap' => 'float',
            'hard_cap' => 'float',
            'min_contribution' => 'float',
            'max_contribution' => 'float',
            'raised_amount' => 'float',
            'presale_rate' => 'float',
            'listing_rate' => 'float',
            'liquidity_percent' => 'integer',
            'lock_days' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'participants_count' => 'integer',
        ];
    }

    public function getProgressPercentAttribute(): float
    {
        if ($this->hard_cap <= 0) {
            return 0.0;
        }

        return round(min(100, ($this->raised_amount / $this->hard_cap) * 100), 2);
    }

    public function token(): BelongsTo
    {
        return $this->belongsTo(Token::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class)->latest();
    }
}
