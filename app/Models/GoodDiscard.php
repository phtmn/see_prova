<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoodDiscard extends Model
{
    use HasFactory;

    protected $fillable = [
        'good_id',
        'user_id',
        'reason',
        'discarded_at',
    ];

    // Define que este histórico pertence a um Bem
    public function good(): BelongsTo
    {
        return $this->belongsTo(Good::class);
    }
    
    // Define que este histórico pertence a um Usuário
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Opcional: Para usar a coluna 'discarded_at' como um objeto Carbon
    protected $casts = [
        'discarded_at' => 'datetime',
    ];
}