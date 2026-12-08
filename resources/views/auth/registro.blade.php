<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear cuenta | TeamFlow</title>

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

                <span class="eyebrow">TRABAJA EN EQUIPO</span>

                <h1>Convierte tus ideas en grandes resultados.</h1>

                <p>
                    Crea proyectos, administra tareas y mantén
                    el control de tus fechas de entrega.
                </p>

                <div class="preview-card">
                    <h3>Todo en un solo lugar</h3>
                    <p>Gestión de proyectos</p>
                    <p>Colaboración entre usuarios</p>
                    <p>Seguimiento de actividades</p>
                    <p>Control de fechas límite</p>
                </div>

            </div>

            <small>TeamFlow — Team Project Manager</small>

        </section>

        <section class="auth-form">

            <div class="form-content">

                <span class="eyebrow purple">COMIENZA AHORA</span>

                <h2>Crear una cuenta</h2>

                <p class="muted">
                    Completa tus datos para registrarte.
                </p>

                @if($errors->any())
                    <div class="alert danger">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('registro.guardar') }}"
                    method="POST"
                    id="registroForm"
                >

                    @csrf

                    <div class="form-row">

                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Tu nombre"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="apellido">Apellido</label>
                            <input
                                type="text"
                                id="apellido"
                                name="apellido"
                                value="{{ old('apellido') }}"
                                placeholder="Tu apellido"
                                maxlength="100"
                                required
                            >
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="correo@ejemplo.com"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="username">Nombre de usuario</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="usuario123"
                                pattern="[A-Za-z0-9_-]+"
                                maxlength="50"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input
                                type="tel"
                                id="telefono"
                                name="telefono"
                                value="{{ old('telefono') }}"
                                placeholder="10 dígitos"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                inputmode="numeric"
                                required
                            >
                        </div>

                    </div>

                    <div class="form-group">

                        <label for="password">Contraseña</label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Mínimo 8 caracteres"
                                minlength="8"
                                autocomplete="new-password"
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

                    <div class="form-group">

                        <label for="password_confirmation">
                            Confirmar contraseña
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Repite tu contraseña"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                    <button type="submit" class="btn-primary">
                        Crear mi cuenta
                    </button>

                </form>

                <p class="auth-link">
                    ¿Ya tienes una cuenta?
                    <a href="{{ route('login') }}">Inicia sesión</a>
                </p>

            </div>

        </section>

    </main>

    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>