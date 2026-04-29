@extends('layouts.main')
@section('content')
    <div class="ventana-aplicacion" style="background: white; border: 2px solid #aec2fc;">
        <div style="background: #c3d4ff; color: black; padding: 10px; font-weight: bold;">
            Música <a href="{{ route('inicio') }}"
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
                    @forelse($musicas as $musica)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;">
                                🎵 {{ $musica->titulo }}
                            </td>
                            <td>{{ $musica->artista }}</td>
                            <td>{{ $musica->fecha_de_creacion }}</td>
                            <td style="text-align: right;">
                                <form action="{{ route('musica.eliminar') }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="cancion_id" value="{{ $musica->id }}">
                                    <button type="submit"
                                        style="background: none; border: none; font-size: 1.2em; cursor: pointer;"
                                        title="Eliminar de mi biblioteca">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px; color: #888;">No tienes canciones
                                en tu biblioteca. ¡Ve a Lares Downloads!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
