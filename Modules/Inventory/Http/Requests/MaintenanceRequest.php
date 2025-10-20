<?php

namespace Modules\Inventory\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceRequest extends FormRequest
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
            'equipment_id' => 'required|exists:equipment,id',
            'maintenance_type_id' => 'required|exists:maintenance_types,id',
            'scheduled_date' => 'required|date',
            'completed_date' => 'nullable|date|after_or_equal:scheduled_date',
            'status' => 'required|in:programado,en_proceso,completado,cancelado',
            'observations' => 'nullable|string',
            'result' => 'nullable|string',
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
            'equipment_id.required' => 'El equipo es obligatorio',
            'equipment_id.exists' => 'El equipo seleccionado no existe',
            'maintenance_type_id.required' => 'El tipo de mantenimiento es obligatorio',
            'maintenance_type_id.exists' => 'El tipo de mantenimiento seleccionado no existe',
            'scheduled_date.required' => 'La fecha programada es obligatoria',
            'scheduled_date.date' => 'La fecha programada debe ser una fecha válida',
            'completed_date.date' => 'La fecha de finalización debe ser una fecha válida',
            'completed_date.after_or_equal' => 'La fecha de finalización debe ser posterior o igual a la fecha programada',
            'status.required' => 'El estado es obligatorio',
            'status.in' => 'El estado debe ser: programado, en_proceso, completado o cancelado',
            'observations.string' => 'Las observaciones deben ser texto',
            'result.string' => 'El resultado debe ser texto',
        ];
    }
}
