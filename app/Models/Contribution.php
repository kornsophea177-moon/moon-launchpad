<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contribution extends Model
{
    protected $fillable = [
        'launch_pool_id',
        'user_id',
        'wallet_address',
        'amount_native',
        'tokens_allocated',
        'tx_hash',
        'mode',
    ];

    protected function casts(): array
    {
        return [
            'amount_native' => 'float',
            'tokens_allocated' => 'float',
        ];
    }

    public function launchPool(): BelongsTo
    {
        return $this->belongsTo(LaunchPool::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
