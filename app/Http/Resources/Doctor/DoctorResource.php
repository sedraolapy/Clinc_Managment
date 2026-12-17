<?php

namespace App\Http\Resources\Doctor;

use App\Http\Resources\Specialization\SpecializationResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'specialization_id' => $this->specialization_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'is_active' => (bool) $this->is_active,
            'specialization' => $this->whenLoaded('specialization', fn () => new SpecializationResource($this->specialization)),
        ];
    }
}
