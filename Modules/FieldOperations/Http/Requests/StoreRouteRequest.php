<?php

namespace Modules\FieldOperations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRouteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization should be handled by policies
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date', 'after_or_equal:today'],
            'zone' => ['required', 'string', 'max:255'],
            'order' => ['required', 'integer', 'min:1'],
            'start_coordinates' => ['nullable', 'string', 'max:255'],
            'end_coordinates' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:pending,in_progress,completed,cancelled'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'date.required' => 'La fecha es requerida',
            'date.after_or_equal' => 'La fecha debe ser igual o posterior a hoy',
            'zone.required' => 'La zona es requerida',
            'order.required' => 'El orden es requerido',
            'order.min' => 'El orden debe ser mayor a 0',
        ];
    }
}
