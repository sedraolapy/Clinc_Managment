<?php

namespace App\Http\Resources\Appointment;

use App\Http\Resources\Doctor\DoctorResource;
use App\Http\Resources\Patient\PatientResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // 'doctor_id' => $this->doctor_id,
            // 'patient_id' => $this->patient_id,
            'appointment_at' => $this->appointment_at,
            'status' => $this->status,
            'notes' => $this->notes,
            'doctor' => $this->whenLoaded('doctor', fn () => new DoctorResource($this->doctor)),
            'patient' => $this->whenLoaded('patient', fn () => new PatientResource($this->patient)),

        ];
    }
}
