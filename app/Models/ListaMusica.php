<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListaMusica extends Model
{
    protected $table = 'lista_musicas';
    protected $fillable = [
        'id',
        'imagen',
        'titulo',
        'artista',
        'fecha_de_creación',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
