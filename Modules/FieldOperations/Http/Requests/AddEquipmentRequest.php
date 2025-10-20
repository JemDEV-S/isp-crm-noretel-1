<?php

namespace Modules\FieldOperations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddEquipmentRequest extends FormRequest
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
            'equipment' => ['required', 'array', 'min:1'],
            'equipment.*.equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'equipment.*.serial' => ['required', 'string', 'unique:installed_equipment,serial'],
            'equipment.*.mac_address' => ['nullable', 'string'],
            'equipment.*.status' => ['sometimes', 'in:installed,active,inactive,removed,faulty'],
        ];
    }
}
