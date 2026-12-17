<?php

namespace App\Http\Controllers\Api\Patient\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\Auth\RegisterRequest;
use App\Http\Resources\Patient\PatientResource;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function Register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $patient = Patient::create($data);

        $token = $patient->createToken('patient')->plainTextToken;

        return response()->json([
            'message' => 'Patient registered successfully',
            'data' => new PatientResource($patient),
            'token' => $token,
        ]);
    }
}
