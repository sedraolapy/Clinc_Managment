<?php

namespace App\Http\Requests\Specialization;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSpecializationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $specialization = $this->route('specialization');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('specializations', 'name')->ignore($specialization)],
            'description' => ['sometimes', 'nullable', 'string'],
        ];
    }
}
