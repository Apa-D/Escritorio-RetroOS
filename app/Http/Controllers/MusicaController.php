<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cancion;
use Illuminate\Support\Facades\Auth;

class MusicaController extends Controller
{
    public function lares()
    {
        $canciones = Cancion::all();
       
        $mis_canciones_ids = Auth::user()->canciones->pluck('id')->toArray();

        return view('lares', compact('canciones', 'mis_canciones_ids'));
    }

    public function biblioteca()
    {
        $musicas = Auth::user()->canciones;
        return view('musica', compact('musicas'));
    }
    public function descargar(Request $request)
    {
        $user = auth()->user();
        $conteo = $user->canciones()->count();
        if ($conteo >= 3) {
            return view('errors.limite_canciones');
        }
        $user->canciones()->syncWithoutDetaching([$request->cancion_id]);

        return back()->with('success', 'Canción instalada correctamente.');
    }

    public function eliminar(Request $request)
    {
        Auth::user()->canciones()->detach($request->cancion_id);

        return back()->with('info', 'Canción eliminada de tu colección.');
    }
}
