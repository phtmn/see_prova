<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;


class HomeResource extends JsonResource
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
            'usuario' => $this->user->name,
            'imagem' => "http://ponto-de-coleta.test/goods-image/" . $this->image,
            'favorito' => $this->favorite,
            'criacao' => $this->created_at->format('d/m/Y')
        ];
    }
}
