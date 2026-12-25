<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TokenAllocation extends Model
{
    protected $fillable = [
        'token_id',
        'label',
        'percentage',
        'vesting_months',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'float',
            'vesting_months' => 'integer',
        ];
    }

    public function token(): BelongsTo
    {
        return $this->belongsTo(Token::class);
    }
}
