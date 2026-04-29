<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>@yield('page_title', 'RetroOS')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body
    style="
    background-image: url('{{ asset(Auth::check() ? Auth::user()->panel?->background ?? 'images/background/Wall_Windows.jpg' : 'images/background/Wall_Windows.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    margin: 0;
    height: 100vh;
">

    <main class="page-wrapper" style="position: relative; z-index: 10;">
        @yield('content')
    </main>

    <div class="taskbar">
        <a href="{{ route('inicio') }}" class="start-button">
            <svg width="18" height="18" viewBox="0 0 20 20" fill="white">
                <rect x="0" y="0" width="9" height="9" />
                <rect x="10" y="0" width="9" height="9" />
                <rect x="0" y="10" width="9" height="9" />
                <rect x="10" y="10" width="9" height="9" />
            </svg>
            Inicio
        </a>
        <a href="{{ route('login') }}" class="logout-button"
            style="background-color: #17a2b8; padding: 0 20px; height: 100%; font-size: 0.9rem; font-family: 'Segoe UI', sans-serif;">
            Cerrar sesión
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white" style="margin-left: 5px;">
                <path
                    d="M16 17v-3H9v-4h7V7l5 5-5 5M14 2a2 2 0 012 2v2h-2V4H5v16h9v-2h2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V4a2 2 0 012-2h9z" />
            </svg>
        </a>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
