<?php

namespace Modules\FieldOperations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInstallationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'contract_id' => ['sometimes', 'integer', 'exists:contracts,id'],
            'technician_id' => ['sometimes', 'integer', 'exists:employees,id'],
            'route_id' => ['nullable', 'integer', 'exists:routes,id'],
            'scheduled_date' => ['sometimes', 'date'],
            'completed_date' => ['nullable', 'date'],
            'status' => ['sometimes', 'in:scheduled,in_progress,completed,cancelled,rescheduled'],
            'notes' => ['nullable', 'string'],
            'customer_signature' => ['nullable', 'string'],
        ];
    }
}
