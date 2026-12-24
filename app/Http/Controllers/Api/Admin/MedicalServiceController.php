<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicalServiceRequest;
use App\Http\Resources\MedicalServiceResource;
use App\Models\MedicalService;
use Illuminate\Http\Request;

class MedicalServiceController extends Controller
{
    public function index()
    {
        $medicalServices = MedicalService::all();
        return sendResponse(
            __('messages.retrived_successfully'),
            MedicalServiceResource::collection($medicalServices),
            200
        );
    }

    public function store(StoreMedicalServiceRequest $request)
    {
        $validatedData = $request->validated();

        $medicalService = MedicalService::create($validatedData);

        return new MedicalServiceResource($medicalService);
    }
}
