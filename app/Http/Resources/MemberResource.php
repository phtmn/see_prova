<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;

class MemberResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'usuario' => $this->user->name,
            'nome' => $this->name,
            'email' => $this->email,
            'senha' => Hash::make($this->password),
            'criacao' => $this->created_at->format('d/m/Y')
        ];
    }
}
