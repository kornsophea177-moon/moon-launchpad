<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaunchPoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pool_type' => ['required', 'in:presale,fair_launch,bonding_curve'],
            'soft_cap' => ['required', 'numeric', 'min:0.1'],
            'hard_cap' => ['required', 'numeric', 'gte:soft_cap'],
            'min_contribution' => ['required', 'numeric', 'min:0.001'],
            'max_contribution' => ['required', 'numeric', 'gte:min_contribution'],
            'presale_rate' => ['required', 'numeric', 'min:1'],
            'listing_rate' => ['required', 'numeric', 'min:1'],
            'liquidity_percent' => ['required', 'integer', 'min:51', 'max:100'],
            'lock_days' => ['required', 'integer', 'min:30', 'max:1825'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }
}
