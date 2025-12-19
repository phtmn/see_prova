<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->user->name,
            'phone' => $this->phone,
            'bio' => $this->bio,
            'avatar' => $this->avatar,
            'address_zipcode' => $this->address_zipcode,
            'address_street' => $this->address_street,
            'address_number' => $this->address_number,
            'address_state' => $this->address_state,
            'address_city' => $this->address_city,
            'address_district' => $this->address_district,
        ];
    }
}
