<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panel extends Model
{
    protected $fillable = [
        'user_id',
        'background',
        'avatar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
