<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'image',
        'validity_date',
        'whatsapp',
    ];

    /**
     * Relacionamento com o usuário (quem criou a oferta).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
