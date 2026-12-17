<?php

namespace App\Http\Requests\Appointment;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'appointment_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_id.required' => 'Doctor ID is required.',
            'doctor_id.integer' => 'Doctor ID must be an integer.',
            'doctor_id.exists' => 'The selected doctor does not exist.',
            'appointment_at.required' => 'Appointment date and time is required.',
            'appointment_at.date' => 'Appointment date and time must be a valid date.',
            'appointment_at.after' => 'Appointment date and time must be in the future.',
            'notes.string' => 'Notes must be a string.',
        ];
    }
}
