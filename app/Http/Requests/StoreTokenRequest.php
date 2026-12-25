<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTokenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'symbol' => ['required', 'string', 'min:2', 'max:12', 'alpha_num'],
            'chain_id' => ['required', 'exists:chains,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'logo_gradient' => ['nullable', 'string', 'max:120'],
            'total_supply' => ['required', 'regex:/^[0-9]+$/'],
            'decimals' => ['required', 'integer', 'min:0', 'max:18'],
            'token_type' => ['required', 'in:standard,mintable,burnable,taxable'],
            'is_mintable' => ['boolean'],
            'is_burnable' => ['boolean'],
            'is_pausable' => ['boolean'],
            'has_max_tx' => ['boolean'],
            'has_max_wallet' => ['boolean'],
            'max_tx_bps' => ['nullable', 'integer', 'min:50', 'max:1000'],
            'max_wallet_bps' => ['nullable', 'integer', 'min:100', 'max:2000'],
            'buy_tax_bps' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'sell_tax_bps' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'marketing_wallet' => ['nullable', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'website' => ['nullable', 'url', 'max:255'],
            'twitter' => ['nullable', 'url', 'max:255'],
            'telegram' => ['nullable', 'url', 'max:255'],
            'discord' => ['nullable', 'url', 'max:255'],
            'deployment_mode' => ['required', 'in:simulated,onchain'],
            'launch_now' => ['boolean'],
            'contract_address' => ['nullable', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'tx_hash' => ['nullable', 'regex:/^0x[a-fA-F0-9]{64}$/'],
            'deployer_wallet' => ['nullable', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'initial_price_usd' => ['nullable', 'numeric', 'min:0'],
            'allocations' => ['nullable', 'array', 'max:8'],
            'allocations.*.label' => ['required_with:allocations', 'string', 'max:60'],
            'allocations.*.percentage' => ['required_with:allocations', 'numeric', 'min:0', 'max:100'],
            'allocations.*.vesting_months' => ['nullable', 'integer', 'min:0', 'max:120'],
            'allocations.*.color' => ['nullable', 'string', 'max:20'],
            'enable_pool' => ['boolean'],
            'pool_type' => ['nullable', 'in:presale,fair_launch,bonding_curve'],
            'soft_cap' => ['nullable', 'numeric', 'min:0.1'],
            'hard_cap' => ['nullable', 'numeric', 'min:0.1'],
            'min_contribution' => ['nullable', 'numeric', 'min:0.001'],
            'max_contribution' => ['nullable', 'numeric', 'min:0.001'],
            'presale_rate' => ['nullable', 'numeric', 'min:1'],
            'listing_rate' => ['nullable', 'numeric', 'min:1'],
            'liquidity_percent' => ['nullable', 'integer', 'min:51', 'max:100'],
            'lock_days' => ['nullable', 'integer', 'min:30', 'max:1825'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $allocations = $this->input('allocations');
            if (is_array($allocations) && count($allocations) > 0) {
                $total = array_sum(array_map(fn ($a) => (float) ($a['percentage'] ?? 0), $allocations));
                if (abs($total - 100) > 0.05) {
                    $validator->errors()->add('allocations', "Tokenomics allocations must sum to 100% (currently {$total}%).");
                }
            }

            if ($this->boolean('enable_pool')) {
                if ((float) $this->input('soft_cap', 0) > (float) $this->input('hard_cap', 0)) {
                    $validator->errors()->add('soft_cap', 'Soft cap cannot exceed hard cap.');
                }
                if ((float) $this->input('min_contribution', 0) > (float) $this->input('max_contribution', 0)) {
                    $validator->errors()->add('min_contribution', 'Minimum contribution cannot exceed maximum contribution.');
                }
            }
        });
    }
}
