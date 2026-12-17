<?php

namespace App\Http\Controllers\Api\patient;

use App\Enums\AppointmentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Http\Resources\Appointment\AppointmentResource;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function book(StoreAppointmentRequest $request)
    {
        $data = $request->validated();

        $doctor = Doctor::where('id', $data['doctor_id'])->where('is_active', true)->first();

        if( !$doctor) {
            return response()->json([
                'message' => 'Doctor not found or inactive.',
            ], 404);
        }

        $existingAppointment = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('appointment_at', $data['appointment_at'])
            ->where('status', '!=', AppointmentStatusEnum::CANCELLED->value)
            ->first();

        if ($existingAppointment) {
            return response()->json([
                'message' => 'The doctor is already booked for this time slot.',
            ], 409);

        }

        $data['patient_id'] = Auth::user()->id;
        $data['status'] = AppointmentStatusEnum::PENDING->value;
        $appointment = Appointment::create($data);
        return new AppointmentResource($appointment->load(['doctor.specialization', 'patient']));
    }

}
