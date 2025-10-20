<?php

namespace Modules\Inventory\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaterialRequest extends FormRequest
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
            'type' => 'required|string|max:255',
            'unit_of_measure' => 'required|string|max:255',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'cost' => 'required|numeric|min:0',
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
            'type.required' => 'El tipo es obligatorio',
            'type.string' => 'El tipo debe ser texto',
            'type.max' => 'El tipo no puede exceder 255 caracteres',
            'unit_of_measure.required' => 'La unidad de medida es obligatoria',
            'unit_of_measure.string' => 'La unidad de medida debe ser texto',
            'unit_of_measure.max' => 'La unidad de medida no puede exceder 255 caracteres',
            'current_stock.required' => 'El stock actual es obligatorio',
            'current_stock.integer' => 'El stock actual debe ser un número entero',
            'current_stock.min' => 'El stock actual no puede ser negativo',
            'minimum_stock.required' => 'El stock mínimo es obligatorio',
            'minimum_stock.integer' => 'El stock mínimo debe ser un número entero',
            'minimum_stock.min' => 'El stock mínimo no puede ser negativo',
            'cost.required' => 'El costo es obligatorio',
            'cost.numeric' => 'El costo debe ser un número',
            'cost.min' => 'El costo no puede ser negativo',
        ];
    }
}
