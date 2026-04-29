<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;
    protected $table = 'users';
    protected $fillable = [
        'user_name',
        'password',
    ];
    protected $hidden = [
        'password'
    ];

    public function listas_de_musica()
    {
        return $this->hasMany(ListaMusica::class, 'user_id', 'id');
    }

    public function panel()
    {
        return $this->hasOne(Panel::class);
    }

    public function canciones()
    {
        return $this->belongsToMany(Cancion::class, 'cancion_user');
    }
}
