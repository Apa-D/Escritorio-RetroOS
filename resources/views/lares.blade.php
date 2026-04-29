@extends('layouts.main')
@section('content')
    <div class="ventana-aplicacion" style="background: white; border: 2px solid #333;">
        <div style="background: #222; color: white; padding: 10px; font-weight: bold;">
            Lares downloads <a href="{{ route('inicio') }}"
                style="float: right; background: #ff5c5c; color: white; padding: 0 10px; cursor:pointer; text-decoration: none;">X</a>
        </div>
        <div style="padding: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="text-align: left; padding: 10px;">Titulo</th>
                        <th style="text-align: left; padding: 10px;">Artista</th>
                        <th style="text-align: left; padding: 10px;">Fecha de creación</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($canciones as $cancion)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;">
                                🎵 {{ $cancion->titulo }}
                            </td>
                            <td>{{ $cancion->artista }}</td>
                            <td>{{ $cancion->fecha_de_creacion }}</td>
                            <td style="text-align: right;">
                                @if (in_array($cancion->id, $mis_canciones_ids))
                                    <span style="color: green; font-weight: bold; font-size: 1.2em;">✔</span>
                                @else
                                    <form action="{{ route('lares.descargar') }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <input type="hidden" name="cancion_id" value="{{ $cancion->id }}">
                                        <button type="submit"
                                            style="background: none; border: none; color: #4dc3ff; font-weight: bold; font-size: 1.2em; cursor: pointer;">🔽</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
