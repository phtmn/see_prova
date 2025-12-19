<?php

namespace App\Http\Resources;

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
            'codigo' => $this->id,
            'nome' => $this->name,
            'email' => $this->email,
            'bio' => $this->bio,
            'imagem' => "http://ponto-de-coleta.test/profile-image/" . $this->image,
            'bairro' => $this->district,
            'cidade' => $this->city,
            'estado' => $this->state,
            'usuario' => $this->usertype,
            'criacao' => $this->created_at->format('d/m/Y')
        ];
    }
}
