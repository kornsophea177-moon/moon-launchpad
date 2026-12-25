<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContributePoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount_native' => ['required', 'numeric', 'min:0.001'],
            'wallet_address' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'mode' => ['required', 'in:simulated,onchain'],
            'tx_hash' => ['nullable', 'regex:/^0x[a-fA-F0-9]{64}$/'],
        ];
    }
}
