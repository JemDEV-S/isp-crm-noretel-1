<?php

namespace Modules\FieldOperations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRouteRequest extends FormRequest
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
            'date' => ['sometimes', 'date'],
            'zone' => ['sometimes', 'string', 'max:255'],
            'order' => ['sometimes', 'integer', 'min:1'],
            'start_coordinates' => ['nullable', 'string', 'max:255'],
            'end_coordinates' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:pending,in_progress,completed,cancelled'],
        ];
    }
}
