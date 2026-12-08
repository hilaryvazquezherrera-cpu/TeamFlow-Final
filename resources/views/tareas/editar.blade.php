@extends('layouts.app')

@section('title', 'Editar tarea')

@section('content')

<h1>
    {{ $esEncargado ? 'Editar tarea' : 'Actualizar avance de tarea' }}
</h1>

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

@if (!$esEncargado)
    <p>
        Como responsable de esta tarea, únicamente puedes
        actualizar su estado y registrar las horas reales.
    </p>
@endif

<form action="{{ route('tareas.update', [$proyecto, $tarea]) }}"
      method="POST"
      id="formularioTarea">

    @csrf
    @method('PUT')

    <h2>Información de la tarea</h2>

    {{-- CAMPOS EXCLUSIVOS DEL ENCARGADO DEL PROYECTO --}}

    @if ($esEncargado)

        <p>
            <label for="nombre">Nombre de la tarea:</label><br>

            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre', $tarea->nombre) }}"
                   maxlength="255"
                   required>
        </p>

        <p>
            <label for="descripcion">Descripción:</label><br>

            <textarea id="descripcion"
                      name="descripcion"
                      rows="5"
                      maxlength="2000"
                      required>{{ old('descripcion', $tarea->descripcion) }}</textarea>
        </p>

        <p>
            <label for="encargado_id">Encargado:</label><br>

            <select name="encargado_id" id="encargado_id">

                <option value="">Sin asignar</option>

                <option value="{{ $proyecto->encargado_id }}"
                    @selected(old('encargado_id', $tarea->encargado_id) == $proyecto->encargado_id)>

                    {{ $proyecto->encargado->name }}
                    {{ $proyecto->encargado->apellido }}
                    (Encargado del proyecto)

                </option>

                @foreach ($proyecto->colaboradores as $colaborador)

                    <option value="{{ $colaborador->id }}"
                        @selected(old('encargado_id', $tarea->encargado_id) == $colaborador->id)>

                        {{ $colaborador->name }}
                        {{ $colaborador->apellido }}

                    </option>

                @endforeach

            </select>
        </p>

        <p>
            <label for="horas_estimadas">Horas estimadas:</label><br>

            <input type="number"
                   id="horas_estimadas"
                   name="horas_estimadas"
                   min="0.01"
                   max="999999.99"
                   step="0.01"
                   value="{{ old('horas_estimadas', $tarea->horas_estimadas) }}"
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
                   value="{{ old('fecha_inicio', $tarea->fecha_inicio->format('Y-m-d')) }}"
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
                   value="{{ old('fecha_limite', $tarea->fecha_limite->format('Y-m-d')) }}"
                   required>

            <small>
                No puede superar la fecha límite del proyecto.
            </small>
        </p>

    @else

        {{-- INFORMACIÓN DE SOLO LECTURA PARA COLABORADORES --}}

        <p>
            <strong>Nombre de la tarea:</strong><br>
            {{ $tarea->nombre }}
        </p>

        <p>
            <strong>Descripción:</strong><br>
            {{ $tarea->descripcion }}
        </p>

        <p>
            <strong>Encargado:</strong><br>

            @if ($tarea->encargado)

                {{ $tarea->encargado->name }}
                {{ $tarea->encargado->apellido }}

            @else

                Sin asignar

            @endif
        </p>

        <p>
            <strong>Horas estimadas:</strong><br>
            {{ $tarea->horas_estimadas }} horas
        </p>

        <p>
            <strong>Fecha de inicio:</strong><br>
            {{ $tarea->fecha_inicio->format('d/m/Y') }}
        </p>

        <p>
            <strong>Fecha límite:</strong><br>
            {{ $tarea->fecha_limite->format('d/m/Y') }}
        </p>

    @endif

    {{-- ALERTAS DE VENCIMIENTO --}}

    @if ($tarea->retrasado)

        <p class="alerta-retraso">
            <strong>Alerta:</strong>
            Esta tarea tiene {{ $tarea->dias_retraso }}
            día(s) de retraso.
        </p>

    @elseif ($tarea->proximo_vencer)

        <p class="alerta-preventiva">
            <strong>Alerta:</strong>
            Esta tarea está próxima a vencer.
        </p>

    @endif

    <hr>

    {{-- CAMPOS EDITABLES PARA AMBOS USUARIOS --}}

    <h2>Estado y avance de la tarea</h2>

    <p>
        <label for="status">Estado:</label><br>

        <select name="status" id="status" required>

            <option value="agendado"
                @selected(old('status', $tarea->status) == 'agendado')>
                Agendado
            </option>

            <option value="en_proceso"
                @selected(old('status', $tarea->status) == 'en_proceso')>
                En proceso
            </option>

            <option value="en_revision"
                @selected(old('status', $tarea->status) == 'en_revision')>
                En revisión
            </option>

            {{-- SOLO EL ENCARGADO PUEDE FINALIZAR --}}

            @if ($esEncargado)

                <option value="finalizado"
                    @selected(old('status', $tarea->status) == 'finalizado')>
                    Finalizado
                </option>

            @endif

        </select>
    </p>

    @if (!$esEncargado)

        <p>
            <small>
                Cuando termines tu trabajo, selecciona
                En revisión para que el encargado del
                proyecto pueda revisar y finalizar la tarea.
            </small>
        </p>

    @endif

    <p>
        <label for="horas_reales">Horas reales:</label><br>

        <input type="number"
               id="horas_reales"
               name="horas_reales"
               min="0"
               max="999999.99"
               step="0.01"
               value="{{ old('horas_reales', $tarea->horas_reales) }}"
               @required($esEncargado && old('status', $tarea->status) === 'finalizado')>

        <small>
            Registra el tiempo real dedicado a la tarea.
            Es obligatorio cuando se finaliza.
        </small>
    </p>

    @if ($tarea->fecha_finalizacion)

        <p>
            <strong>Fecha de finalización:</strong>
            {{ $tarea->fecha_finalizacion->format('d/m/Y H:i') }}
        </p>

    @endif

    <hr>

    <button type="submit">

        {{ $esEncargado ? 'Guardar cambios' : 'Actualizar avance' }}

    </button>

    <a href="{{ route('proyectos.show', $proyecto) }}">
        Cancelar
    </a>

</form>

<script>

    const formulario = document.getElementById('formularioTarea');

    const estado = document.getElementById('status');
    const horasReales = document.getElementById('horas_reales');

    const inicio = document.getElementById('fecha_inicio');
    const limite = document.getElementById('fecha_limite');

    // Las fechas únicamente son editables por
    // el encargado del proyecto.

    const inicioProyecto = inicio ? inicio.min : null;
    const limiteProyecto = inicio ? inicio.max : null;

    // VALIDACIÓN DE HORAS REALES.

    function validarHoras() {

        horasReales.required = estado.value === 'finalizado';

    }

    // VALIDACIÓN DE FECHAS.

    function validarFechas() {

        // Si es colaborador, no existen estos campos.

        if (!inicio || !limite) {
            return;
        }

        // Limpiar mensajes anteriores.

        inicio.setCustomValidity('');
        limite.setCustomValidity('');

        // Actualizar el rango permitido.

        limite.min = inicio.value && inicio.value >= inicioProyecto
            ? inicio.value
            : inicioProyecto;

        limite.max = limiteProyecto;

        // Validar fecha de inicio.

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

        // Validar fecha límite.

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

    // EVENTOS DEL FORMULARIO.

    estado.addEventListener('change', validarHoras);

    if (inicio && limite) {

        inicio.addEventListener('input', validarFechas);
        limite.addEventListener('input', validarFechas);

        inicio.addEventListener('change', validarFechas);
        limite.addEventListener('change', validarFechas);

    }

    formulario.addEventListener('submit', function (evento) {

        validarHoras();
        validarFechas();

        if (!formulario.checkValidity()) {

            evento.preventDefault();
            formulario.reportValidity();

        }

    });

    // Ejecutar las validaciones al cargar la página.

    validarHoras();
    validarFechas();

</script>

@endsection 
