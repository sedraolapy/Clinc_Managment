<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\UpdateAppointmentStatus;
use App\Http\Requests\IndexAppointmentRequest;
use App\Http\Resources\Appointment\AppointmentResource;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(IndexAppointmentRequest $request)
    {
        $doctorId = Auth::user()->id;
        $query = Doctor::find($doctorId)->appointments()->orderBy('created_at', 'asc')->with(['patient']);

        if($request->filled('status')) {
            $query->where('status', $request->status)->get();
        }

        $appointments = $query->get();

        return AppointmentResource::collection($appointments);
    }

    public function changeStatus(UpdateAppointmentStatus $request, $appointmentId)
    {
        $data = $request->validated();
        $appointment = Appointment::where('id', $appointmentId)->first();
        $appointment->update([
            'status' => $data['status'],
            ]);
        $appointment->refresh();

        return new AppointmentResource($appointment);
    }
}
