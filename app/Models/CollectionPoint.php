<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'material',
        'image',
        'city',
        'state',
        'district',
        'zipcode',
        'address',
        'number',
        'whatsapp',
        'is_visible',
        'home_pickup',         
    ];

    protected $casts = [
        'is_visible'    => 'boolean',
        'home_pickup'   => 'boolean',
        'material_type' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'material_pev');
    }
}
