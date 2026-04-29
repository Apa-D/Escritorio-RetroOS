<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Wilson XD</title>
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #5A7EDC;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .header {
            background-color: #003399;
            height: 100px;
            width: 100%;
            flex-shrink: 0;
        }

        .footer {
            background-color: #003399;
            height: 100px;
            width: 100%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 50px;
        }

        .footer a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .left-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            padding-right: 50px;
            color: white;
        }

        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-start;
            padding-left: 50px;
            border-left: 1px solid rgba(255, 255, 255, 0.4);
            /* Give it some height so the border shows nicely */
            min-height: 400px;
            padding-top: 20px;
            overflow-y: auto;
        }

        .welcome-box {
            display: inline-block;
            text-align: left;
        }

        .welcome-center {
            text-align: center;
        }

        .windows-logo {
            margin-bottom: 15px;
            transform: perspective(200px) rotateY(-15deg);
        }

        .system-name {
            font-size: 3.5rem;
            font-weight: normal;
            margin: 0 0 20px 0;
        }

        .instruction-text {
            font-size: 1.2rem;
            max-width: 350px;
            margin: 0;
            line-height: 1.4;
        }

        .user-list {
            list-style: none;
            padding: 0;
            margin: 0;
            width: 100%;
            max-width: 450px;
        }

        .user-item {
            display: flex;
            align-items: flex-start;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .user-item:hover,
        .user-item.active {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 5px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.5);
            margin-right: 15px;
            background-color: white;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 60px;
        }

        .user-name {
            color: white;
            font-size: 1.4rem;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .password-form {
            display: none;
            margin-top: 8px;
            align-items: center;
        }

        .user-item.active .password-form {
            display: flex;
        }

        .password-input {
            padding: 5px 10px;
            border-radius: 4px;
            border: none;
            outline: none;
            width: 180px;
            font-size: 1rem;
        }

        .submit-btn {
            background-color: #3A8926;
            color: white;
            border: 1px solid white;
            border-radius: 4px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .submit-btn:hover {
            background-color: #45a02e;
        }

        .error-message {
            color: #ffcccc;
            font-size: 0.9rem;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header"></div>
    <div class="main-content">
        <div class="left-panel">
            <div class="welcome-box">
                <div class="welcome-center">
                    <svg class="windows-logo" width="100" height="100" viewBox="0 0 20 20" fill="white">
                        <rect x="0" y="0" width="9" height="9" />
                        <rect x="10" y="0" width="9" height="9" />
                        <rect x="0" y="10" width="9" height="9" />
                        <rect x="10" y="10" width="9" height="9" />
                    </svg>
                    <h1 class="system-name">Wilson XD</h1>
                </div>
                <p class="instruction-text">Para comenzar, haz clic en tu nombre de usuario e ingresa tu contraseña.</p>
            </div>
        </div>

        <div class="right-panel">
            @php
                $selectedUser = old('user_name') ?: $users->first()->user_name ?? '';
            @endphp

            <ul class="user-list">
                @foreach ($users as $index => $user)
                    <li class="user-item {{ $selectedUser == $user->user_name ? 'active' : '' }}"
                        onclick="selectUser(this, '{{ $user->user_name }}')">
                        <img src="{{ asset($user->panel->avatar ?? 'images/user_icon/user_icon_1.png') }}"
                            alt="Avatar" class="user-avatar">
                        <div class="user-info">
                            <span class="user-name">{{ $user->user_name }}</span>
                            <div class="password-form">
                                <form action="{{ route('login.check') }}" method="POST"
                                    style="display: flex; align-items: center; margin: 0;">
                                    @csrf
                                    <input type="hidden" name="user_name" value="{{ $user->user_name }}">
                                    <input type="password" name="password" class="password-input"
                                        placeholder="Contraseña" required onclick="event.stopPropagation();"
                                        {{ $selectedUser == $user->user_name ? 'autofocus' : '' }}>
                                    <button type="submit" class="submit-btn"
                                        onclick="event.stopPropagation();">→</button>
                                </form>
                            </div>
                            @if (session('is_failed') && old('user_name') == $user->user_name)
                                <div class="error-message">me andas troleando</div>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="footer">
        <a href="{{ route('register') }}">Crear una cuenta en este equipo</a>
    </div>

    <script>
        function selectUser(element, username) {
            document.querySelectorAll('.user-item').forEach(function(item) {
                item.classList.remove('active');
            });
            element.classList.add('active');
            var input = element.querySelector('.password-input');
            if (input) {
                input.focus();
            }
        }
    </script>
</body>

</html>
