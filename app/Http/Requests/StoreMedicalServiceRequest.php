<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalServiceRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'name' => 'required|array',
            'description' => 'required|array',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('validation.name_required'),
            'description.required' => __('validation.description_required'),
            'price.required' => __('validation.price_required'),
            'duration.required' => __('validation.duration_required'),
            'is_active.boolean' => __('validation.is_active_boolean'),
        ];
    }
}
