<?php

namespace Modules\FieldOperations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteInstallationRequest extends FormRequest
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
            'notes' => ['nullable', 'string'],
            'customer_signature' => ['nullable', 'string'],
            'equipment' => ['nullable', 'array'],
            'equipment.*.equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'equipment.*.serial' => ['required', 'string', 'unique:installed_equipment,serial'],
            'equipment.*.mac_address' => ['nullable', 'string'],
            'equipment.*.status' => ['sometimes', 'in:installed,active,inactive,removed,faulty'],
            'materials' => ['nullable', 'array'],
            'materials.*.material_id' => ['required', 'integer', 'exists:materials,id'],
            'materials.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'equipment.*.equipment_id.required' => 'El ID del equipo es requerido',
            'equipment.*.equipment_id.exists' => 'El equipo no existe',
            'equipment.*.serial.required' => 'El número de serie es requerido',
            'equipment.*.serial.unique' => 'El número de serie ya está registrado',
            'materials.*.material_id.required' => 'El ID del material es requerido',
            'materials.*.material_id.exists' => 'El material no existe',
            'materials.*.quantity.required' => 'La cantidad es requerida',
            'materials.*.quantity.min' => 'La cantidad debe ser mayor a 0',
        ];
    }
}
