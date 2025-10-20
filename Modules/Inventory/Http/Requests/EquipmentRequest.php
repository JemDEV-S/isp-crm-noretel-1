<?php

namespace Modules\Inventory\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EquipmentRequest extends FormRequest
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
            'equipment_type' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'status' => 'required|in:disponible,en_uso,en_mantenimiento,dañado,dado_de_baja',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'location' => 'nullable|string|max:255',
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
            'equipment_type.required' => 'El tipo de equipo es obligatorio',
            'equipment_type.string' => 'El tipo de equipo debe ser texto',
            'equipment_type.max' => 'El tipo de equipo no puede exceder 255 caracteres',
            'model.required' => 'El modelo es obligatorio',
            'model.string' => 'El modelo debe ser texto',
            'model.max' => 'El modelo no puede exceder 255 caracteres',
            'status.required' => 'El estado es obligatorio',
            'status.in' => 'El estado debe ser: disponible, en_uso, en_mantenimiento, dañado o dado_de_baja',
            'current_stock.required' => 'El stock actual es obligatorio',
            'current_stock.integer' => 'El stock actual debe ser un número entero',
            'current_stock.min' => 'El stock actual no puede ser negativo',
            'minimum_stock.required' => 'El stock mínimo es obligatorio',
            'minimum_stock.integer' => 'El stock mínimo debe ser un número entero',
            'minimum_stock.min' => 'El stock mínimo no puede ser negativo',
            'location.string' => 'La ubicación debe ser texto',
            'location.max' => 'La ubicación no puede exceder 255 caracteres',
        ];
    }
}
