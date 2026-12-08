<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | TeamFlow</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body class="auth-body">

    <main class="auth-container">

        <section class="auth-banner">

            <div class="brand">
                <span class="brand-icon">TF</span>
                TeamFlow
            </div>

            <div class="banner-content">

                <span class="eyebrow">GESTIÓN DE PROYECTOS</span>

                <h1>Grandes proyectos comienzan con un gran equipo.</h1>

                <p>
                    Organiza tus actividades, colabora con tu equipo
                    y alcanza tus objetivos desde un solo lugar.
                </p>

                <div class="preview-card">

                    <span>Progreso del proyecto</span>

                    <h2>75%</h2>

                    <div class="progress">
                        <div style="width: 75%"></div>
                    </div>

                    <p>Organización, colaboración y productividad.</p>

                </div>

            </div>

            <small>TeamFlow — Team Project Manager</small>

        </section>

        <section class="auth-form">

            <div class="form-content">

                <span class="eyebrow purple">BIENVENIDO A TEAMFLOW</span>

                <h2>Iniciar sesión</h2>

                <p class="muted">
                    Ingresa tus datos para acceder a tu cuenta.
                </p>

                @if(session('success'))
                    <div class="alert success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert danger">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.autenticar') }}" method="POST">

                    @csrf

                    <div class="form-group">

                        <label for="identificador">
                            Correo electrónico o usuario
                        </label>

                        <input
                            type="text"
                            id="identificador"
                            name="identificador"
                            value="{{ old('identificador') }}"
                            placeholder="Ingresa tu correo o usuario"
                            autocomplete="username"
                            maxlength="255"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="password">Contraseña</label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Ingresa tu contraseña"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="mostrarPassword('password', this)"
                            >
                                Mostrar
                            </button>

                        </div>

                    </div>

                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        Recordar mi sesión
                    </label>

                    <button type="submit" class="btn-primary">
                        Iniciar sesión
                    </button>

                </form>

                <p class="auth-link">
                    ¿No tienes una cuenta?
                    <a href="{{ route('registro') }}">Regístrate</a>
                </p>

            </div>

        </section>

    </main>

    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>