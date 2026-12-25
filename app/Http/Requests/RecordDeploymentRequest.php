<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordDeploymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'contract_address' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'tx_hash' => ['required', 'regex:/^0x[a-fA-F0-9]{64}$/'],
            'deployer_wallet' => ['nullable', 'regex:/^0x[a-fA-F0-9]{40}$/'],
        ];
    }
}
