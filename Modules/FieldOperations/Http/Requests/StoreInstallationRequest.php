<?php

namespace Modules\FieldOperations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInstallationRequest extends FormRequest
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
            'contract_id' => ['required', 'integer', 'exists:contracts,id'],
            'technician_id' => ['required', 'integer', 'exists:employees,id'],
            'route_id' => ['nullable', 'integer', 'exists:routes,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['sometimes', 'in:scheduled,in_progress,completed,cancelled,rescheduled'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'contract_id.required' => 'El contrato es requerido',
            'contract_id.exists' => 'El contrato no existe',
            'technician_id.required' => 'El técnico es requerido',
            'technician_id.exists' => 'El técnico no existe',
            'scheduled_date.required' => 'La fecha programada es requerida',
            'scheduled_date.after_or_equal' => 'La fecha debe ser igual o posterior a hoy',
        ];
    }
}
