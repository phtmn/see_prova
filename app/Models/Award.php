<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    use HasFactory;

    const CREATE_STUFF = 'CREATE_STUFF';
    const CREATE_GOOD = 'CREATE_GOOD';
    const INVITE_MEMBER = 'INVITE_ACCEPTED';
    const UPDATE_PROFILE = 'UPDATE_PROFILE';
}
