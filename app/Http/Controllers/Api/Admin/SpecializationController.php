<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Specialization\StoreSpecializationRequest;
use App\Http\Requests\Specialization\UpdateSpecializationRequest;
use App\Http\Resources\Specialization\SpecializationResource;
use App\Models\Specialization;

class SpecializationController extends Controller
{
    public function index()
    {
        $specializations = Specialization::all();

        return response()->json([
            'data' => SpecializationResource::collection($specializations),
        ]);
    }

    public function store(StoreSpecializationRequest $request)
    {
        $data = $request->validated();
        $specialization = Specialization::create($data);

        return response()->json([
            'data' => new SpecializationResource($specialization),
        ]);
    }

    public function show($id)
    {
        $specialization = Specialization::findOrFail($id);

        return response()->json([
            'data' => new SpecializationResource($specialization),
        ]);
    }

    public function update(UpdateSpecializationRequest $request, $id)
    {
        $specialization = Specialization::findOrFail($id);
        $data = $request->validated();
        $specialization->update($data);
        $updatedSpecialization = $specialization->refresh();

        return response()->json([
            'data' => new SpecializationResource($updatedSpecialization),
        ]);
    }

    public function destroy($id)
    {
        $specialization = Specialization::findOrFail($id);
        $specialization->delete();

        return response()->json([
            'message' => 'Specialization deleted successfully.',
        ]);
    }
}
