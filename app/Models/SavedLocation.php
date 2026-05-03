<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedLocation extends Model
{
    protected $fillable = [
        'user_id',
        'city_name',
        'country',
        'latitude',
        'longitude',
        'order',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
