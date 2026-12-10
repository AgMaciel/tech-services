<?php

namespace App\Http\Requests\Operations;

use App\Models\ServiceOrder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tenant_id !== null;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(array_keys(ServiceOrder::STATUSES))],
            'note' => ['nullable', 'string', 'max:5000', 'required_if:status,cancelled'],
        ];
    }
}
