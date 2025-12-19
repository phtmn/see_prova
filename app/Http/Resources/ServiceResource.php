<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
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
            'imagem' => "http://ponto-de-coleta.test/service-image/" . $this->image,
            'nome' => $this->title,
            'descricao' => $this->description,
            'preco' => $this->price,
            'intencao' => $this->intention,
            'criacao' => $this->created_at->format('d/m/Y')
        ];
    }
}
