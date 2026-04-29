@extends('layouts.auth_main')

@section('content')
<div style="background-color: #2b5797; color: white; height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; font-family: 'Segoe UI', sans-serif;">
    <div style="max-width: 800px; padding: 20px;">
        <h1 style="font-size: 120px; margin: 0;">:(</h1>
        <h2 style="font-size: 45px; margin-bottom: 20px;">Disco sin espacio</h2>
        <p style="font-size: 20px; line-height: 1.6; margin-bottom: 40px;">
            Tu almacenamiento en disco solo soporta 3 canciones. Si quieres descargar nuevas canciones, deberás eliminar algunas de las anteriores desde tu biblioteca de música.
        </p>

        <a href="{{ route('inicio') }}"
           style="background: white; color: #2b5797; padding: 12px 30px; text-decoration: none; font-weight: bold; border-radius: 4px; text-transform: uppercase;">
           Volver al inicio
        </a>
    </div>
</div>
@endsection
