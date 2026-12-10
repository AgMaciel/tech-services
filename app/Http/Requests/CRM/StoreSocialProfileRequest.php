<?php

namespace App\Http\Requests\CRM;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSocialProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tenant_id !== null;
    }

    public function rules(): array
    {
        return [
            'contact_id' => ['nullable', 'integer', 'exists:crm_contacts,id'],
            'network_name' => ['required', 'string', 'max:30', Rule::in(['whatsapp', 'linkedin', 'twitter', 'instagram', 'reclameaqui'])],
            'social_user_id' => ['required', 'string', 'max:255'],
            'handle' => ['nullable', 'string', 'max:100'],
            'profile_url' => ['nullable', 'url', 'max:2048'],
            'follower_count' => ['nullable', 'integer', 'min:0'],
            'influence_score' => ['nullable', 'integer', 'between:0,100'],
        ];
    }
}
