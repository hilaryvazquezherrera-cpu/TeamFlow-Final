@extends('layouts.app')

@section('title', $proyecto->nombre)

@section('content')

@php
    $esEncargado = $proyecto->esEncargado(Auth::user());

    $estadosTarea = [
        'agendado' => 'Agendado',
        'en_proceso' => 'En proceso',
        'en_revision' => 'En revisión',
        'finalizado' => 'Finalizado'
    ];

    $tareas = $proyecto->tareas;
@endphp

<div class="project-detail">

    <div class="page-header">

        <div>
            <a href="{{ route('proyectos.index') }}">
                ← Volver a proyectos
            </a>

            <h1>{{ $proyecto->nombre }}</h1>

            <p>Administración y seguimiento del proyecto</p>
        </div>

        @if($esEncargado)
            <a class="btn-primary"
               href="{{ route('proyectos.edit', $proyecto) }}">
                Editar proyecto
            </a>
        @endif

    </div>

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

    {{-- INFORMACIÓN GENERAL --}}

    <section class="panel">

        <div class="section-heading">

            <div>
                <h2>Información general</h2>
                <p>{{ $proyecto->descripcion }}</p>
            </div>

            <span class="status-badge status-{{ $proyecto->status }}">
                {{ $proyecto->status_texto }}
            </span>

        </div>

        <div class="detail-grid">

            <div>
                <small>Encargado</small>

                <strong>
                    {{ $proyecto->encargado->name }}
                    {{ $proyecto->encargado->apellido }}
                </strong>

                <span class="muted">
                    {{ $proyecto->encargado->username }}
                </span>
            </div>

            <div>
                <small>Fecha de inicio</small>

                <strong>
                    {{ $proyecto->fecha_inicio->format('d/m/Y') }}
                </strong>
            </div>

            <div>
                <small>Fecha límite</small>

                <strong>
                    {{ $proyecto->fecha_limite->format('d/m/Y') }}
                </strong>
            </div>

            @if($proyecto->fecha_finalizacion)
                <div>
                    <small>Fecha de finalización</small>

                    <strong>
                        {{ $proyecto->fecha_finalizacion->format('d/m/Y H:i') }}
                    </strong>
                </div>
            @endif

        </div>

        <div class="project-metadata">
            <strong>Progreso del proyecto</strong>
            <strong>{{ $proyecto->progreso }}%</strong>
        </div>

        <progress
            max="100"
            value="{{ $proyecto->progreso }}"
            aria-label="Progreso del proyecto">
        </progress>

        @if($proyecto->status === 'finalizado')

            <p class="delivery-ok">
                Proyecto finalizado correctamente.
            </p>

        @elseif($proyecto->retrasado)

            <p class="alert danger">
                Proyecto retrasado:
                {{ $proyecto->dias_retraso }} día(s).
            </p>

        @elseif($proyecto->proximo_vencer)

            <p class="alert warning">
                La fecha límite vence dentro de los próximos 3 días.
            </p>

        @else

            <p class="delivery-ok">
                Estado de entrega: En tiempo.
            </p>

        @endif

    </section>

    {{-- COLABORADORES --}}

    <section class="panel">

        <div class="section-heading">

            <div>
                <h2>Equipo del proyecto</h2>
                <p>Administra los integrantes del proyecto.</p>
            </div>

            <span class="badge">
                {{ $proyecto->colaboradores->count() }} colaboradores
            </span>

        </div>

        @if($esEncargado)

            @if($usuariosDisponibles->isNotEmpty())

                <form class="member-add"
                      method="POST"
                      action="{{ route('colaboradores.store', $proyecto) }}">

                    @csrf

                    <div>

                        <label for="user_id">
                            Agregar colaborador
                        </label>

                        <select name="user_id"
                                id="user_id"
                                required>

                            <option value="">
                                Selecciona un usuario
                            </option>

                            @foreach($usuariosDisponibles as $usuario)

                                <option value="{{ $usuario->id }}">

                                    {{ $usuario->name }}
                                    {{ $usuario->apellido }}
                                    ({{ $usuario->username }})

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <button type="submit" class="btn-primary">
                        Agregar colaborador
                    </button>

                </form>

            @else

                <p class="muted">
                    No hay usuarios disponibles para agregar.
                </p>

            @endif

        @endif

        @if($proyecto->colaboradores->isEmpty())

            <div class="empty-state">
                No hay colaboradores asignados todavía.
            </div>

        @else

            <div class="table-responsive">

                <table class="modern-table">

                    <thead>
                        <tr>
                            <th>Integrante</th>
                            <th>Usuario</th>
                            <th>Rol</th>

                            @if($esEncargado)
                                <th>Acciones</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($proyecto->colaboradores as $colaborador)

                            <tr>

                                <td>

                                    <div class="member-info">

                                        <span class="member-avatar">
                                            {{ mb_strtoupper(
                                                mb_substr($colaborador->name, 0, 1) .
                                                mb_substr($colaborador->apellido, 0, 1)
                                            ) }}
                                        </span>

                                        <div class="member-details">

                                            <strong>
                                                {{ $colaborador->name }}
                                                {{ $colaborador->apellido }}
                                            </strong>

                                            <small>
                                                Integrante del equipo
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    {{ $colaborador->username }}
                                </td>

                                <td>
                                    <span class="role-badge">
                                        Colaborador
                                    </span>
                                </td>

                                @if($esEncargado)

                                    <td>

                                        <form method="POST"
                                              action="{{ route('colaboradores.destroy', [$proyecto, $colaborador]) }}"
                                              onsubmit="return confirm('¿Deseas eliminar a este colaborador?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-delete">
                                                Eliminar
                                            </button>

                                        </form>

                                    </td>

                                @endif

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>

    {{-- TAREAS DEL PROYECTO --}}

    <section class="panel">

        <div class="section-heading">

            <div>
                <h2>Tareas del proyecto</h2>

                <p>
                    Consulta los responsables, avances y fechas de entrega.
                </p>
            </div>

            @if($esEncargado && $proyecto->status !== 'finalizado')

                <a class="btn-primary"
                   href="{{ route('tareas.create', $proyecto) }}">
                    + Nueva tarea
                </a>

            @endif

        </div>

        <div class="task-summary">

            <div class="task-summary-card">
                <span>Total de tareas</span>
                <strong>{{ $tareas->count() }}</strong>
            </div>

            <div class="task-summary-card">
                <span>Agendadas</span>

                <strong>
                    {{ $tareas->where('status', 'agendado')->count() }}
                </strong>
            </div>

            <div class="task-summary-card blue">
                <span>En proceso</span>

                <strong>
                    {{ $tareas->where('status', 'en_proceso')->count() }}
                </strong>
            </div>

            <div class="task-summary-card purple">
                <span>En revisión</span>

                <strong>
                    {{ $tareas->where('status', 'en_revision')->count() }}
                </strong>
            </div>

            <div class="task-summary-card green">
                <span>Finalizadas</span>

                <strong>
                    {{ $tareas->where('status', 'finalizado')->count() }}
                </strong>
            </div>

            <div class="task-summary-card red">
                <span>Retrasadas</span>

                <strong>
                    {{ $tareas->filter(fn($tarea) => $tarea->retrasado)->count() }}
                </strong>
            </div>

        </div>

        @if($tareas->isEmpty())

            <div class="empty-state">
                No hay tareas registradas en este proyecto.
            </div>

        @else

            <div class="table-responsive"
                 tabindex="0"
                 aria-label="Tabla de tareas">

                <table class="modern-table tasks-table">

                    <thead>

                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Encargado</th>
                            <th>Estado</th>
                            <th>Horas estimadas</th>
                            <th>Horas reales</th>
                            <th>Diferencia</th>
                            <th>Inicio</th>
                            <th>Fecha límite</th>
                            <th>Finalización</th>
                            <th>Entrega</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($tareas as $tarea)

                            <tr class="{{ $tarea->retrasado ? 'tarea-retrasada' : '' }}">

                                <td>
                                    <strong>{{ $tarea->nombre }}</strong>
                                </td>

                                <td>
                                    {{ $tarea->descripcion }}
                                </td>

                                <td>

                                    @if($tarea->encargado)

                                        <div class="member-info">

                                            <span class="member-avatar small-avatar">

                                                {{ mb_strtoupper(
                                                    mb_substr($tarea->encargado->name, 0, 1) .
                                                    mb_substr($tarea->encargado->apellido, 0, 1)
                                                ) }}

                                            </span>

                                            <span>
                                                {{ $tarea->encargado->name }}
                                                {{ $tarea->encargado->apellido }}
                                            </span>

                                        </div>

                                    @else

                                        <span class="muted">
                                            Sin asignar
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <span class="status-badge status-{{ $tarea->status }}">

                                        {{ $estadosTarea[$tarea->status] ?? $tarea->status }}

                                    </span>

                                </td>

                                <td>
                                    {{ $tarea->horas_estimadas }} h
                                </td>

                                <td>

                                    {{ $tarea->horas_reales !== null
                                        ? $tarea->horas_reales . ' h'
                                        : 'Pendiente' }}

                                </td>

                                <td>

                                    @if($tarea->diferencia_horas !== null)

                                        <span class="{{ $tarea->diferencia_horas > 0 ? 'text-danger' : 'text-success' }}">

                                            {{ $tarea->diferencia_horas > 0 ? '+' : '' }}
                                            {{ $tarea->diferencia_horas }} h

                                        </span>

                                    @else

                                        <span class="muted">—</span>

                                    @endif

                                </td>

                                <td>
                                    {{ $tarea->fecha_inicio->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $tarea->fecha_limite->format('d/m/Y') }}
                                </td>

                                <td>

                                    {{ $tarea->fecha_finalizacion
                                        ? $tarea->fecha_finalizacion->format('d/m/Y H:i')
                                        : 'Pendiente' }}

                                </td>

                                <td>

                                    @if($tarea->status === 'finalizado')

                                        <span class="status-badge status-finalizado">
                                            Finalizada
                                        </span>

                                    @elseif($tarea->retrasado)

                                        <span class="status-badge status-retrasado">
                                            {{ $tarea->dias_retraso }} día(s) de retraso
                                        </span>

                                    @elseif($tarea->proximo_vencer)

                                        <span class="status-badge status-warning">
                                            Próxima a vencer
                                        </span>

                                    @else

                                        <span class="status-badge status-finalizado">
                                            En tiempo
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="table-actions">

                                        @if($proyecto->status !== 'finalizado')

                                            @if($esEncargado)

                                                <a class="action-edit"
                                                   href="{{ route('tareas.edit', [$proyecto, $tarea]) }}">
                                                    Editar
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('tareas.destroy', [$proyecto, $tarea]) }}"
                                                      onsubmit="return confirm('¿Deseas eliminar esta tarea?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="action-delete">
                                                        Eliminar
                                                    </button>

                                                </form>

                                            @elseif($tarea->encargado_id == Auth::id() && $tarea->status !== 'finalizado')

                                                <a class="action-edit"
                                                   href="{{ route('tareas.edit', [$proyecto, $tarea]) }}">
                                                    Actualizar tarea
                                                </a>

                                            @elseif($tarea->encargado_id === null && $tarea->status !== 'finalizado')

                                                <form method="POST"
                                                      action="{{ route('tareas.autoasignar', [$proyecto, $tarea]) }}">

                                                    @csrf

                                                    <button type="submit"
                                                            class="action-assign">
                                                        Asignarme tarea
                                                    </button>

                                                </form>

                                            @else

                                                <span class="muted">
                                                    Sin acciones disponibles
                                                </span>

                                            @endif

                                        @else

                                            <span class="muted">
                                                Proyecto finalizado
                                            </span>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <p class="table-note">
                Desliza horizontalmente para consultar todas las columnas.
            </p>

        @endif

    </section>

    {{-- RESUMEN DE HORAS --}}

    <section class="panel">

        <div class="section-heading">

            <div>
                <h2>Resumen de horas</h2>
                <p>Seguimiento del tiempo dedicado al proyecto.</p>
            </div>

        </div>

        <div class="hours-summary">

            <div class="hours-summary-card estimated-card">

                <span>Horas estimadas</span>

                <strong>
                    {{ number_format($tareas->sum('horas_estimadas'), 2) }} h
                </strong>

                <small>Tiempo planificado</small>

            </div>

            <div class="hours-summary-card actual-card">

                <span>Horas reales</span>

                <strong>
                    {{ number_format($tareas->sum('horas_reales'), 2) }} h
                </strong>

                <small>Tiempo registrado</small>

            </div>

        </div>

    </section>

    {{-- HISTORIAL DE ACTIVIDADES --}}

    <section class="panel">

        <div class="section-heading">

            <div>

                <h2>Historial de actividades</h2>

                <p>
                    Registro de movimientos y cambios realizados en el proyecto.
                </p>

            </div>

            <span class="badge">
                {{ $proyecto->historial->count() }} movimientos
            </span>

        </div>

        @if($proyecto->historial->isEmpty())

            <div class="empty-state">
                No hay movimientos registrados.
            </div>

        @else

            <div class="project-timeline">

                @foreach($proyecto->historial as $registro)

                    <article class="project-timeline-item">

                        <span class="project-timeline-dot"></span>

                        <div class="history-card">

                            <div class="history-card-header">

                                <strong>
                                    {{ $registro->accion }}
                                </strong>

                                <time>
                                    {{ $registro->created_at->format('d/m/Y H:i') }}
                                </time>

                            </div>

                            <p>
                                {{ $registro->descripcion }}
                            </p>

                            <div class="history-user">

                                <span class="history-avatar">

                                    {{ mb_strtoupper(
                                        mb_substr($registro->nombre_usuario, 0, 1)
                                    ) }}

                                </span>

                                <span>
                                    {{ $registro->nombre_usuario }}
                                </span>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </section>

</div>

@endsection