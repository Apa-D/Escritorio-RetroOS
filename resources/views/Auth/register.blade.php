<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - Wilson XD</title>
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
            justify-content: center;
            padding-left: 50px;
            border-left: 1px solid rgba(255, 255, 255, 0.4);
            min-height: 400px;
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

        .register-card {
            background-color: #6C8DE3;
            /* Lighter blue to simulate the translucent box */
            border-radius: 8px;
            padding: 30px;
            width: 100%;
            max-width: 250px;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* Subtly differentiate it from the background */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .register-avatar {
            width: 80px;
            height: 80px;
            border-radius: 5px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.5);
            margin-bottom: 25px;
            background-color: white;
        }

        .form-input {
            width: 100%;
            padding: 8px 12px;
            border-radius: 4px;
            border: none;
            outline: none;
            margin-bottom: 15px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .submit-btn {
            background-color: #3A8926;
            color: white;
            border: 1px solid white;
            border-radius: 4px;
            padding: 8px 20px;
            font-size: 1.1rem;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            transition: background-color 0.2s;
        }

        .submit-btn:hover {
            background-color: #45a02e;
        }

        .error-message {
            color: #ffcccc;
            font-size: 0.9rem;
            margin-top: 5px;
            text-align: center;
            list-style: none;
            padding: 0;
        }

        .success-message {
            color: #ccffcc;
            font-size: 0.9rem;
            margin-top: 5px;
            text-align: center;
            font-weight: bold;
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
            <div class="register-card">
                <img src="{{ asset('images/user_icon/user_icon_1.png') }}" alt="Avatar" class="register-avatar">

                <form action="{{ route('register.store') }}" method="POST"
                    style="width: 100%; display: flex; flex-direction: column; align-items: center;">
                    @csrf
                    <input type="text" name="user_name" value="{{ old('user_name') }}" class="form-input"
                        placeholder="Nombre de usuario" required>
                    <input type="password" name="password" class="form-input" placeholder="Contraseña" required>

                    @if (session('was_created'))
                        <p class="success-message">Tu cuenta ha sido creada con éxito 🎉</p>
                    @endif

                    @if ($errors->any())
                        <ul class="error-message">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <button type="submit" class="submit-btn">Crear cuenta</button>
                </form>
            </div>
        </div>
    </div>
    <div class="footer">
        <a href="{{ route('login') }}">Ya tengo una cuenta</a>
    </div>
</body>

</html>
