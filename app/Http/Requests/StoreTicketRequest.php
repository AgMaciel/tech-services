<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tenant_id !== null;
    }

    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:160'],
            'type' => ['required', 'string', Rule::in(array_keys(Ticket::TYPES))],
            'severity' => ['required', 'string', Rule::in(array_keys(Ticket::SEVERITIES))],
            'module' => ['required', 'string', Rule::in(array_keys(Ticket::MODULES))],
            'environment' => ['required', 'string', Rule::in(array_keys(Ticket::ENVIRONMENTS))],
            'endpoint' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
        ];
    }
}
