<?php

namespace Modules\FieldOperations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddMaterialsRequest extends FormRequest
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
            'materials' => ['required', 'array', 'min:1'],
            'materials.*.material_id' => ['required', 'integer', 'exists:materials,id'],
            'materials.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
