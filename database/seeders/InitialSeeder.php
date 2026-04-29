<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cancion;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        // 2. Catálogo de 10 canciones para Lares Downloads
        $canciones = [
            ['titulo' => 'Bohemian Rhapsody', 'artista' => 'Queen', 'fecha_de_creacion' => '1975-10-31'],
            ['titulo' => 'Billie Jean', 'artista' => 'Michael Jackson', 'fecha_de_creacion' => '1983-01-02'],
            ['titulo' => 'Blinding Lights', 'artista' => 'The Weeknd', 'fecha_de_creacion' => '2019-11-29'],
            ['titulo' => 'Shape of You', 'artista' => 'Ed Sheeran', 'fecha_de_creacion' => '2017-01-06'],
            ['titulo' => 'Sunshine', 'artista' => 'OneRepublic', 'fecha_de_creacion' => '2021-08-12'],
            ['titulo' => 'Levitating', 'artista' => 'Dua Lipa', 'fecha_de_creacion' => '2020-03-27'],
            ['titulo' => 'Smells Like Teen Spirit', 'artista' => 'Nirvana', 'fecha_de_creacion' => '1991-09-10'],
            ['titulo' => 'Hotel California', 'artista' => 'Eagles', 'fecha_de_creacion' => '1976-12-08'],
            ['titulo' => 'Rolling in the Deep', 'artista' => 'Adele', 'fecha_de_creacion' => '2010-11-29'],
            ['titulo' => 'As It Was', 'artista' => 'Harry Styles', 'fecha_de_creacion' => '2022-04-01'],
        ];

        foreach ($canciones as $cancion) {
            // updateOrCreate evita que se dupliquen si corres el seeder varias veces
            Cancion::updateOrCreate(['titulo' => $cancion['titulo']], $cancion);
        }
    }
}
