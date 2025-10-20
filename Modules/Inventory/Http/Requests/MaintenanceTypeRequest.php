<?php

namespace Modules\Inventory\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'required|integer|min:1',
            'checklist' => 'nullable|array',
        ];

        // Si es una actualización, hacer algunos campos opcionales
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules = array_map(function ($rule) {
                return str_replace('required|', 'sometimes|', $rule);
            }, $rules);
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'name.string' => 'El nombre debe ser texto',
            'name.max' => 'El nombre no puede exceder 255 caracteres',
            'description.string' => 'La descripción debe ser texto',
            'frequency.required' => 'La frecuencia es obligatoria',
            'frequency.integer' => 'La frecuencia debe ser un número entero',
            'frequency.min' => 'La frecuencia debe ser al menos 1 día',
            'checklist.array' => 'La lista de verificación debe ser un arreglo',
        ];
    }
}
