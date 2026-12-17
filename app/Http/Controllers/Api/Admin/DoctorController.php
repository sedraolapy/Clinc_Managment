<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\StoreDoctorRequest;
use App\Http\Requests\Doctor\UpdateDoctorRequest;
use App\Http\Resources\Doctor\DoctorResource;
use App\Models\Doctor;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('specialization')->latest()->get();

        return response()->json([
            'data' => DoctorResource::collection($doctors),
        ]);
    }

    public function store(StoreDoctorRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $doctor = Doctor::create($data)->load('specialization');

        return response()->json([
            'data' => new DoctorResource($doctor),
        ]);
    }

    public function show($id)
    {
        $doctor = Doctor::with('specialization')->findOrFail($id);

        return response()->json([
            'data' => new DoctorResource($doctor),
        ]);
    }

    public function update(UpdateDoctorRequest $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $doctor->update($data);
        $updatedDoctor = $doctor->refresh()->load('specialization');

        return response()->json([
            'data' => new DoctorResource($updatedDoctor),
        ]);
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return response()->json([
            'message' => 'Doctor deleted successfully.',
        ]);
    }
}
