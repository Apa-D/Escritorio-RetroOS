@extends('layouts.main')

@section('content')
    <div class="ventana-aplicacion"
        style="background: white; border: 2px solid #333; max-width: 800px; margin: 40px auto; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
        <div
            style="background: #222; color: white; padding: 10px; font-weight: bold; display: flex; justify-content: space-between; align-items: center;">
            <span>Juegos</span>
            <a href="{{ route('inicio') }}"
                style="background: #ff5c5c; color: white; padding: 0 10px; font-weight: bold; cursor:pointer; text-decoration: none;">X</a>
        </div>
        <div style="padding: 30px;">
            <div class="lista_juegos" style="display: flex; gap: 30px; flex-wrap: wrap; justify-content: flex-start;">
                @foreach ($juegos as $juego)
                    <div class="juego"
                        style="display: flex; flex-direction: column; align-items: center; width: 110px; text-align: center; cursor: pointer; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        <img src="{{ asset('images/' . $juego->imagen) }}" alt="{{ $juego->nombre }}"
                            style="width: 80px; height: 80px; object-fit: cover; border-radius: 15px; margin-bottom: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); border: 2px solid #eee;">
                        <p
                            style="margin: 0; font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: bold; font-size: 0.95rem; color: #333;">
                            {{ $juego->nombre }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
