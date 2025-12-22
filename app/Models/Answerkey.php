<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answerkey extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'subject',
        'question_count',
        'answer_type',
        'feedbacks',
        'responses',
        'attachment',
    ];

    /**
     * Conversão de tipos de atributos.
     * Isso permite que você manipule 'responses' como um array PHP comum.
     */
    protected $casts = [
        'responses' => 'array',
        'feedbacks' => 'array',
        'question_count' => 'integer',
    ];

    /**
     * Relacionamento: Um gabarito pertence a um usuário.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
