<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invite extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inviteLink()
    {
        $link = sprintf('<a href="%s"/>Link para Convite</a>', env('APP_URL') . '/register?invite=' . $this->token);
        $message = sprintf('Convite Aceito %s', '<i class="ai-circle-check-filled fs-base text-success ms-2"></i>');

        return  !$this->used_at ? $link  : $message;
    }
}
