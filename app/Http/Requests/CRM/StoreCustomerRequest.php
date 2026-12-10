<?php

namespace App\Http\Requests\CRM;

use App\Models\CRM\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tenant_id !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'trade_name' => ['nullable', 'string', 'max:255'],
            'document_number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('crm_customers', 'document_number')
                    ->where('tenant_id', $this->user()->tenant_id)
                    ->whereNull('deleted_at'),
            ],
            'type' => ['required', 'string', Rule::in(array_keys(Customer::TYPES))],
            'segment' => ['nullable', 'string', 'max:50'],
            'lifecycle_stage' => ['required', 'string', Rule::in(array_keys(Customer::LIFECYCLE_STAGES))],
            'relationship_score' => ['required', 'integer', 'between:0,100'],
        ];
    }
}
