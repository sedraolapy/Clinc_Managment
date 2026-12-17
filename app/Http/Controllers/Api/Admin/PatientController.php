<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\StorePatientRequest;
use App\Http\Requests\Patient\UpdatePatientRequest;
use App\Http\Resources\Patient\PatientResource;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::all();

        return response()->json([
            'data' => PatientResource::collection($patients),
        ]);
    }

    public function store(StorePatientRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $patient = Patient::create($data);

        return response()->json([
            'data' => new PatientResource($patient),
        ]);
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);

        return response()->json([
            'data' => new PatientResource($patient),
        ]);
    }

    public function update(UpdatePatientRequest $request, $id)
    {
        $patient = Patient::findOrFail($id);
        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $patient->update($data);
        $updatedPatient = $patient->refresh();

        return response()->json([
            'data' => new PatientResource($updatedPatient),
        ]);
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return response()->json([
            'message' => 'Patient deleted successfully.',
        ]);
    }
}
