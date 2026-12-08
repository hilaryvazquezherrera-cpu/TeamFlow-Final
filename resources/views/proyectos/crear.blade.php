@extends('layouts.app')

@section('title', 'Crear proyecto')

@section('content')

    <h1>Crear nuevo proyecto</h1>

    <form action="{{ route('proyectos.store') }}"
          method="POST"
          id="proyectoForm"
          novalidate>

        @csrf

        <div>
            <label for="nombre">Nombre del proyecto:</label>

            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre') }}"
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
                      required>{{ old('descripcion') }}</textarea>

            @error('descripcion')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <div>
            <label for="status">Estado inicial:</label>

            <select id="status" name="status" required>

                <option value="agendado"
                    {{ old('status', 'agendado') === 'agendado' ? 'selected' : '' }}>
                    Agendado
                </option>

                <option value="en_proceso"
                    {{ old('status') === 'en_proceso' ? 'selected' : '' }}>
                    En proceso
                </option>

            </select>

            @error('status')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <div>
            <label for="fecha_inicio">Fecha de inicio:</label>

            <input type="date"
                   id="fecha_inicio"
                   name="fecha_inicio"
                   value="{{ old('fecha_inicio', date('Y-m-d')) }}"
                   required>

            @error('fecha_inicio')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <div>
            <label for="fecha_limite">Fecha límite:</label>

            <input type="date"
                   id="fecha_limite"
                   name="fecha_limite"
                   value="{{ old('fecha_limite') }}"
                   required>

            @error('fecha_limite')
                <p style="color: #dc2626; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <button type="submit">Guardar proyecto</button>

        <a href="{{ route('proyectos.index') }}">Cancelar</a>

    </form>

@endsection