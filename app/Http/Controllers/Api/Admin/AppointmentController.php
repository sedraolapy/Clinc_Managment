<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Http\Requests\Appointment\UpdateAppointmentRequest;
use App\Http\Resources\Appointment\AppointmentResource;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['doctor.specialization', 'patient'])->get();

        return response()->json([
            'data' => AppointmentResource::collection($appointments),
        ]);
    }

    public function store(StoreAppointmentRequest $request)
    {
        $data = $request->validated();
        $appointment = Appointment::create($data)->load(['doctor.specialization', 'patient']);

        return response()->json([
            'data' => new AppointmentResource($appointment),
        ]);
    }

    public function show($id)
    {
        $appointment = Appointment::with(['doctor.specialization', 'patient'])->findOrFail($id);

        return response()->json([
            'data' => new AppointmentResource($appointment),
        ]);
    }

    public function update(UpdateAppointmentRequest $request, $id)
    {
        $data  = $request->validated();
        $appointment = Appointment::findOrFail($id);
        $appointment->update($data);
        $updatedAppointment = $appointment->refresh()->load(['doctor.specialization', 'patient']);

        return response()->json([
            'data' => new AppointmentResource($updatedAppointment),
        ]);
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return response()->json([
            'message' => 'Appointment deleted successfully.',
        ]);
    }

    
}
