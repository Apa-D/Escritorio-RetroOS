@extends('layouts.main')

@section('content')
    <div class="Escritorio" style="padding: 40px; display: flex; align-items: flex-start; gap: 40px; flex-wrap: wrap;">

        <a href="{{ route('lares') }}"
            style="display: flex; flex-direction: column; align-items: center; text-decoration: none; color: white; width: 100px; text-align: center; transition: background-color 0.2s; padding: 10px; border-radius: 5px;"
            onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'"
            onmouseout="this.style.backgroundColor='transparent'">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="white"
                style="margin-bottom: 8px; filter: drop-shadow(2px 2px 3px rgba(0,0,0,0.5));">
                <path
                    d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z" />
            </svg>
            <span
                style="font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: bold; font-size: 0.9rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.8); line-height: 1.2;">Lares<br>downloads</span>
        </a>

        <a href="{{ route('panel_de_control') }}"
            style="display: flex; flex-direction: column; align-items: center; text-decoration: none; color: white; width: 100px; text-align: center; transition: background-color 0.2s; padding: 10px; border-radius: 5px;"
            onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'"
            onmouseout="this.style.backgroundColor='transparent'">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="white"
                style="margin-bottom: 8px; filter: drop-shadow(2px 2px 3px rgba(0,0,0,0.5));">
                <path
                    d="M19.14,12.94c0.04-0.3,0.06-0.61,0.06-0.94c0-0.32-0.02-0.64-0.06-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61 l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41 h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.73,8.87 C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.06,0.94l-2.03,1.58 c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54 c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96 c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.49-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6 s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z" />
            </svg>
            <span
                style="font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: bold; font-size: 0.9rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.8); line-height: 1.2;">Panel
                de<br>control</span>
        </a>

        <a href="{{ route('musica') }}"
            style="display: flex; flex-direction: column; align-items: center; text-decoration: none; color: white; width: 100px; text-align: center; transition: background-color 0.2s; padding: 10px; border-radius: 5px;"
            onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'"
            onmouseout="this.style.backgroundColor='transparent'">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="white"
                style="margin-bottom: 8px; filter: drop-shadow(2px 2px 3px rgba(0,0,0,0.5));">
                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
            </svg>
            <span
                style="font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: bold; font-size: 0.9rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.8); line-height: 1.2;">Música</span>
        </a>

        <a href="{{ route('juegos') }}"
            style="display: flex; flex-direction: column; align-items: center; text-decoration: none; color: white; width: 100px; text-align: center; transition: background-color 0.2s; padding: 10px; border-radius: 5px;"
            onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'"
            onmouseout="this.style.backgroundColor='transparent'">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="white"
                style="margin-bottom: 8px; filter: drop-shadow(2px 2px 3px rgba(0,0,0,0.5));">
                <path
                    d="M21.58 16.09l-1.09-7.66C20.18 6.05 18.04 4 15.5 4H8.5C5.96 4 3.82 6.05 3.51 8.43l-1.09 7.66C2.2 17.63 3.39 19 4.94 19c.68 0 1.32-.27 1.8-.75L9 16h6l2.25 2.25c.48.48 1.13.75 1.8.75 1.56 0 2.75-1.37 2.53-2.91zM11 11H9v2H8v-2H6v-1h2V8h1v2h2v1zm4-1c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm2 3c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z" />
            </svg>
            <span
                style="font-family: 'Segoe UI', Tahoma, sans-serif; font-weight: bold; font-size: 0.9rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.8); line-height: 1.2;">Juegos</span>
        </a>

    </div>
@endsection
