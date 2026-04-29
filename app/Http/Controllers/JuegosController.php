<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Juego
{
    public $nombre;
    public $imagen;

    public function __construct($nombre, $imagen)
    {
        $this->nombre = $nombre;
        $this->imagen = $imagen;
    }
}

class JuegosController extends Controller
{
    public function listadejuegos()
    {
        $juegos = [
            new Juego('Minecraft', 'Minecraft.jpg'),
            new Juego('Zero', 'ZeroCh.jpg'),
            new Juego('Fallout', 'fallout.png'),
            new Juego('GTA', 'gt5.png'),
            new Juego('DeadByDaylight', 'deadbydaylight.png'),
        ];

        return view('juegos', compact('juegos'));
    }
}
