@extends('layouts.app')

@section('title', 'Editar proyecto')

@section('content')

    @php
        $primeraTarea = $proyecto->tareas()
            ->orderBy('fecha_inicio')
            ->first();

        $ultimaTarea = $proyecto->tareas()
            ->orderByDesc('fecha_limite')
            ->first();
    @endphp

    <h1>Editar proyecto</h1>

    <a href="{{ route('proyectos.show', $proyecto) }}">
        Volver al proyecto
    </a>

    <hr>

    <form action="{{ route('proyectos.update', $proyecto) }}"
          method="POST"
          id="proyectoForm"
          novalidate>

        @csrf
        @method('PUT')

        <div>
            <label for="nombre">Nombre del proyecto:</label>

            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre', $proyecto->nombre) }}"
                   maxlength="255"
                   required>

            @error('nombre')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <div>
            <label for="descripcion">Descripción:</label><br>

            <textarea id="descripcion"
                      name="descripcion"
                      rows="4"
                      cols="50"
                      maxlength="2000"
                      required>{{ old('descripcion', $proyecto->descripcion) }}</textarea>

            @error('descripcion')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <div>
            <label for="status">Estado:</label>

            <select id="status" name="status" required>

                @foreach(\App\Models\Proyecto::ESTADOS as $valor => $etiqueta)

                    <option value="{{ $valor }}"
                        @selected(old('status', $proyecto->status) === $valor)>

                        {{ $etiqueta }}

                    </option>

                @endforeach

            </select>

            @error('status')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <hr>

        <h2>Periodo del proyecto</h2>

        @if($primeraTarea && $ultimaTarea)

            <p>
                El proyecto tiene tareas registradas.
                Las nuevas fechas deben incluir el periodo
                de todas las tareas existentes.
            </p>

            <p>
                <strong>Inicio de la primera tarea:</strong>

                {{ $primeraTarea->fecha_inicio->format('d/m/Y') }}

                ({{ $primeraTarea->nombre }})
            </p>

            <p>
                <strong>Vencimiento de la última tarea:</strong>

                {{ $ultimaTarea->fecha_limite->format('d/m/Y') }}

                ({{ $ultimaTarea->nombre }})
            </p>

        @else

            <p>
                Este proyecto todavía no tiene tareas registradas.
                Puedes modificar sus fechas libremente,
                respetando el orden de inicio y finalización.
            </p>

        @endif

        <div>
            <label for="fecha_inicio">Fecha de inicio:</label>

            <input type="date"
                   id="fecha_inicio"
                   name="fecha_inicio"
                   value="{{ old('fecha_inicio', $proyecto->fecha_inicio->format('Y-m-d')) }}"

                   @if($primeraTarea)
                       max="{{ $primeraTarea->fecha_inicio->format('Y-m-d') }}"
                   @endif

                   required>

            @error('fecha_inicio')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror

            @if($primeraTarea)

                <p>
                    <small>
                        La fecha de inicio no puede ser posterior al
                        {{ $primeraTarea->fecha_inicio->format('d/m/Y') }}.
                    </small>
                </p>

            @endif

        </div>

        <br>

        <div>
            <label for="fecha_limite">Fecha límite:</label>

            <input type="date"
                   id="fecha_limite"
                   name="fecha_limite"
                   value="{{ old('fecha_limite', $proyecto->fecha_limite->format('Y-m-d')) }}"

                   @if($ultimaTarea)
                       min="{{ $ultimaTarea->fecha_limite->format('Y-m-d') }}"
                   @endif

                   required>

            @error('fecha_limite')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror

            @if($ultimaTarea)

                <p>
                    <small>
                        La fecha límite no puede ser anterior al
                        {{ $ultimaTarea->fecha_limite->format('d/m/Y') }}.
                    </small>
                </p>

            @endif

        </div>

        <br>

        <button type="submit">
            Guardar cambios
        </button>

        <a href="{{ route('proyectos.show', $proyecto) }}">
            Cancelar
        </a>

    </form>

    <hr>

    <h2>Eliminar proyecto</h2>

    <p>
        Esta acción eliminará el proyecto,
        sus tareas y su historial.
    </p>

    <form action="{{ route('proyectos.destroy', $proyecto) }}"
          method="POST"
          onsubmit="return confirm('¿Seguro que deseas eliminar este proyecto de forma permanente?');">

        @csrf
        @method('DELETE')

        <button type="submit">
            Eliminar proyecto
        </button>

    </form>

    <script>

        const inicio = document.getElementById('fecha_inicio');
        const limite = document.getElementById('fecha_limite');

        const limiteUltimaTarea = limite.min;

        function actualizarFechas() {

            if (inicio.value && limiteUltimaTarea) {

                limite.min = inicio.value > limiteUltimaTarea
                    ? inicio.value
                    : limiteUltimaTarea;

            } else {

                limite.min = inicio.value || limiteUltimaTarea;

            }

        }

        inicio.addEventListener('change', actualizarFechas);

        actualizarFechas();

    </script>

@endsection