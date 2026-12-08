@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')

    <h1>Editar mi cuenta</h1>

    @if($errors->any())

        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

    @endif

    <form action="{{ route('usuarios.update', $usuario) }}"
          method="POST"
          id="usuarioEditarForm">

        @csrf
        @method('PUT')

        <div>
            <label for="name">Nombre:</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $usuario->name) }}"
                   maxlength="100"
                   required>
        </div>

        <br>

        <div>
            <label for="apellido">Apellido:</label>

            <input type="text"
                   id="apellido"
                   name="apellido"
                   value="{{ old('apellido', $usuario->apellido) }}"
                   maxlength="100"
                   required>
        </div>

        <br>

        <div>
            <label for="email">Correo electrónico:</label>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $usuario->email) }}"
                   maxlength="255"
                   required>
        </div>

        <br>

        <div>
            <label for="username">Nombre de usuario:</label>

            <input type="text"
                   id="username"
                   name="username"
                   value="{{ old('username', $usuario->username) }}"
                   pattern="[A-Za-z0-9_\-]+"
                   maxlength="50"
                   required>
        </div>

        <br>

        <div>
            <label for="telefono">Teléfono:</label>

            <input type="tel"
                   id="telefono"
                   name="telefono"
                   value="{{ old('telefono', $usuario->telefono) }}"
                   pattern="[0-9]{10}"
                   maxlength="10"
                   inputmode="numeric"
                   required>
        </div>

        <br>

        <div>
            <label for="password">Nueva contraseña:</label>

            <input type="password"
                   id="password"
                   name="password"
                   minlength="8"
                   autocomplete="new-password">

            <p>
                Deja este campo vacío si no deseas
                cambiar tu contraseña.
            </p>
        </div>

        <div>
            <label for="password_confirmation">Confirmar contraseña:</label>

            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   minlength="8"
                   autocomplete="new-password">
        </div>

        <br>

        <button type="submit">
            Guardar cambios
        </button>

        <a href="{{ route('usuarios.index') }}">
            Cancelar
        </a>

    </form>

    <hr>

    <h2>Eliminar cuenta</h2>

    <p>Esta acción es permanente.</p>

    <form action="{{ route('usuarios.destroy', $usuario) }}"
          method="POST"
          onsubmit="return confirm('¿Seguro que deseas eliminar tu cuenta?');">

        @csrf
        @method('DELETE')

        <label>Contraseña actual:</label>

        <input type="password"
               name="password"
               autocomplete="current-password"
               required>

        <button type="submit">
            Eliminar mi cuenta
        </button>

    </form>

@endsection