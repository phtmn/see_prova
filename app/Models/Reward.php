<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{

    const CREATING_GOODS = 'CREATING_GOODS';
    const CREATING_PROFILE = 'CREATING_PROFILE';
    const CREATING_SERVICE = 'CREATING_SERVICE';

    use HasFactory;
}
