<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $types_transactions = [
            "I" => "crédito",
            "O" => "saque",
            "t" => "Débito",
        ];

        return [
            'type' => $types_transactions[$this->type],
            'description' => $this->description,
            'amount' => 'Tks ' . $this->amount,
            'before' => 'Tks ' . $this->total_before,
            'after' => 'Tks ' . $this->total_after,
            'date' => $this->date
        ];
    }
}
