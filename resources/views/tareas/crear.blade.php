@extends('layouts.app')

@section('title', 'Crear tarea')

@section('content')

<h1>Crear nueva tarea</h1>

<p>Proyecto: {{ $proyecto->nombre }}</p>

<p>
    <strong>Fecha de inicio del proyecto:</strong>
    {{ $proyecto->fecha_inicio->format('d/m/Y') }}
</p>

<p>
    <strong>Fecha límite del proyecto:</strong>
    {{ $proyecto->fecha_limite->format('d/m/Y') }}
</p>

<a href="{{ route('proyectos.show', $proyecto) }}">
    Volver al proyecto
</a>

<hr>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('tareas.store', $proyecto) }}"
      method="POST"
      id="formularioTarea">

    @csrf

    <p>
        <label for="nombre">Nombre de la tarea:</label><br>

        <input type="text"
               id="nombre"
               name="nombre"
               value="{{ old('nombre') }}"
               maxlength="255"
               required>
    </p>

    <p>
        <label for="descripcion">Descripción:</label><br>

        <textarea id="descripcion"
                  name="descripcion"
                  rows="5"
                  maxlength="2000"
                  required>{{ old('descripcion') }}</textarea>
    </p>

    <p>
        <label for="encargado_id">Encargado:</label><br>

        <select name="encargado_id" id="encargado_id">

            <option value="">Sin asignar</option>

            <option value="{{ $proyecto->encargado_id }}"
                @selected(old('encargado_id') == $proyecto->encargado_id)>

                {{ $proyecto->encargado->name }}
                {{ $proyecto->encargado->apellido }}
                (Encargado del proyecto)

            </option>

            @foreach ($proyecto->colaboradores as $colaborador)

                <option value="{{ $colaborador->id }}"
                    @selected(old('encargado_id') == $colaborador->id)>

                    {{ $colaborador->name }}
                    {{ $colaborador->apellido }}

                </option>

            @endforeach

        </select>
    </p>

    <p>
        <strong>Estado inicial:</strong> Agendado

        <input type="hidden"
               name="status"
               value="agendado">
    </p>

    <p>
        <label for="horas_estimadas">Horas estimadas:</label><br>

        <input type="number"
               id="horas_estimadas"
               name="horas_estimadas"
               min="0.01"
               max="999999.99"
               step="0.01"
               value="{{ old('horas_estimadas') }}"
               required>
    </p>

    <hr>

    <h2>Fechas de la tarea</h2>

    <p>
        Las fechas de la tarea deben estar dentro
        del periodo establecido para el proyecto.
    </p>

    <p>
        <label for="fecha_inicio">Fecha de inicio:</label><br>

        <input type="date"
               id="fecha_inicio"
               name="fecha_inicio"
               min="{{ $proyecto->fecha_inicio->format('Y-m-d') }}"
               max="{{ $proyecto->fecha_limite->format('Y-m-d') }}"
               value="{{ old('fecha_inicio') }}"
               required>

        <small>
            No puede ser anterior al inicio del proyecto.
        </small>
    </p>

    <p>
        <label for="fecha_limite">Fecha límite:</label><br>

        <input type="date"
               id="fecha_limite"
               name="fecha_limite"
               min="{{ $proyecto->fecha_inicio->format('Y-m-d') }}"
               max="{{ $proyecto->fecha_limite->format('Y-m-d') }}"
               value="{{ old('fecha_limite') }}"
               required>

        <small>
            No puede superar la fecha límite del proyecto.
        </small>
    </p>

    <hr>

    <button type="submit">
        Crear tarea
    </button>

    <a href="{{ route('proyectos.show', $proyecto) }}">
        Cancelar
    </a>

</form>

<script>

    const formulario = document.getElementById('formularioTarea');

    const inicio = document.getElementById('fecha_inicio');
    const limite = document.getElementById('fecha_limite');

    const inicioProyecto = inicio.min;
    const limiteProyecto = inicio.max;

    function validarFechas() {

        // Limpiar mensajes de validaciones anteriores.

        inicio.setCustomValidity('');
        limite.setCustomValidity('');

        // Establecer el rango permitido para la fecha límite.

        limite.min = inicio.value && inicio.value >= inicioProyecto
            ? inicio.value
            : inicioProyecto;

        limite.max = limiteProyecto;

        // Validar la fecha de inicio.

        if (inicio.value) {

            if (inicio.value < inicioProyecto) {

                inicio.setCustomValidity(
                    'La tarea no puede comenzar antes del inicio del proyecto.'
                );

            } else if (inicio.value > limiteProyecto) {

                inicio.setCustomValidity(
                    'La tarea no puede comenzar después de la fecha límite del proyecto.'
                );

            }

        }

        // Validar la fecha límite.

        if (limite.value) {

            if (limite.value < inicioProyecto) {

                limite.setCustomValidity(
                    'La fecha límite no puede ser anterior al inicio del proyecto.'
                );

            } else if (limite.value > limiteProyecto) {

                limite.setCustomValidity(
                    'La fecha límite de la tarea no puede superar la fecha límite del proyecto.'
                );

            } else if (
                inicio.value &&
                limite.value < inicio.value
            ) {

                limite.setCustomValidity(
                    'La fecha límite no puede ser anterior a la fecha de inicio.'
                );

            }

        }

    }

    inicio.addEventListener('input', validarFechas);
    limite.addEventListener('input', validarFechas);

    inicio.addEventListener('change', validarFechas);
    limite.addEventListener('change', validarFechas);

    formulario.addEventListener('submit', function (evento) {

        validarFechas();

        if (!formulario.checkValidity()) {

            evento.preventDefault();
            formulario.reportValidity();

        }

    });

    validarFechas();

</script>

@endsection