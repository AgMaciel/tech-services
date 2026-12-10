<?php

namespace App\Http\Requests\Commercial;

use App\Models\CRM\Opportunity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCommercialOpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tenant_id !== null;
    }

    public function rules(): array
    {
        return [
            'pipeline_stage' => ['required', 'string', Rule::in(array_keys(Opportunity::STAGES))],
            'loss_reason' => ['required_if:pipeline_stage,closed_lost', 'nullable', 'string', 'max:255'],
        ];
    }
}
