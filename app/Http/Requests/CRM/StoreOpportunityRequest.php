<?php

namespace App\Http\Requests\CRM;

use App\Models\CRM\Opportunity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tenant_id !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'pipeline_stage' => ['required', 'string', Rule::in(array_keys(Opportunity::STAGES))],
            'estimated_value' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'probability_percentage' => ['required', 'integer', 'between:0,100'],
            'expected_close_date' => ['nullable', 'date'],
            'assigned_user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->user()->tenant_id)),
            ],
            'loss_reason' => ['required_if:pipeline_stage,closed_lost', 'nullable', 'string', 'max:255'],
        ];
    }

}
