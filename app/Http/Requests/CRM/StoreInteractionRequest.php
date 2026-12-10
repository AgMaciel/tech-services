<?php

namespace App\Http\Requests\CRM;

use App\Models\CRM\Interaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInteractionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tenant_id !== null;
    }

    public function rules(): array
    {
        return [
            'contact_id' => ['nullable', 'integer', 'exists:crm_contacts,id'],
            'channel' => ['required', 'string', Rule::in(array_keys(Interaction::CHANNELS))],
            'direction' => ['required', 'string', Rule::in(['inbound', 'outbound'])],
            'summary' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:5000'],
            'sentiment_score' => ['nullable', 'numeric', 'between:-1,1'],
        ];
    }
}
