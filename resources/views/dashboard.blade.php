@extends('layouts.app')

@section('title', 'Panel de control')

@section('content')

@php
    $estadosTarea = [
        'agendado' => 'Agendado',
        'en_proceso' => 'En proceso',
        'en_revision' => 'En revisión',
        'finalizado' => 'Finalizado',
    ];

    $datosGrafica = [
        ['nombre' => 'Agendadas', 'cantidad' => $tareasAgendadas, 'color' => '#94a3b8'],
        ['nombre' => 'En proceso', 'cantidad' => $tareasEnProceso, 'color' => '#3b82f6'],
        ['nombre' => 'En revisión', 'cantidad' => $tareasEnRevision, 'color' => '#8b5cf6'],
        ['nombre' => 'Finalizadas', 'cantidad' => $tareasFinalizadas, 'color' => '#10b981'],
    ];

    $segmentos = [];
    $acumulado = 0;

    foreach ($datosGrafica as $dato) {
        if ($totalTareas > 0 && $dato['cantidad'] > 0) {
            $porcentaje = ($dato['cantidad'] / $totalTareas) * 100;
            $fin = $acumulado + $porcentaje;

            $segmentos[] = $dato['color'].' '.$acumulado.'% '.$fin.'%';

            $acumulado = $fin;
        }
    }

    $fondoGrafica = count($segmentos)
        ? 'conic-gradient('.implode(', ', $segmentos).')'
        : '#e2e8f0';

    $maxHoras = max($totalHorasEstimadas, $totalHorasReales, 1);

    $porcentajeEstimadas = ($totalHorasEstimadas / $maxHoras) * 100;
    $porcentajeReales = ($totalHorasReales / $maxHoras) * 100;

    $totalAlertas = $proyectosRetrasados->count()
        + $tareasRetrasadas->count();

    $totalProximos = $proyectosProximos->count()
        + $tareasProximas->count();
@endphp

<div class="dashboard dashboard-modern">

    {{-- BIENVENIDA --}}

    <section class="welcome-banner">

        <div class="welcome-content">

            <span class="welcome-label">
                TU ESPACIO DE TRABAJO
            </span>

            <h1>Bienvenido, {{ $usuario->name }}</h1>

            <p>
                Organiza tus proyectos, colabora con tu equipo
                y alcanza tus objetivos desde un solo lugar.
            </p>

            <div class="welcome-actions">

                <a href="{{ route('proyectos.create') }}"
                   class="welcome-button">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <path d="M12 5v14M5 12h14"/>

                    </svg>

                    Crear proyecto

                </a>

                <a href="{{ route('proyectos.index') }}"
                   class="welcome-button-outline">

                    Ver mis proyectos

                </a>

            </div>

        </div>

        <div class="welcome-decoration" aria-hidden="true">

            <svg viewBox="0 0 200 200" fill="none">

                <rect x="45" y="25" width="110" height="150"
                      rx="15" fill="white" opacity=".12"
                      transform="rotate(12 100 100)"/>

                <rect x="35" y="35" width="110" height="140"
                      rx="12" fill="white" opacity=".9"/>

                <rect x="50" y="52" width="65" height="8"
                      rx="4" fill="#6366f1"/>

                <rect x="50" y="76" width="16" height="16"
                      rx="4" fill="#10b981"/>

                <path d="m54 84 3 3 5-6"
                      stroke="white" stroke-width="2"/>

                <rect x="76" y="80" width="52" height="7"
                      rx="3" fill="#c7d2fe"/>

                <rect x="50" y="103" width="16" height="16"
                      rx="4" fill="#10b981"/>

                <path d="m54 111 3 3 5-6"
                      stroke="white" stroke-width="2"/>

                <rect x="76" y="107" width="52" height="7"
                      rx="3" fill="#c7d2fe"/>

                <rect x="50" y="130" width="16" height="16"
                      rx="4" stroke="#818cf8" stroke-width="2"/>

                <rect x="76" y="134" width="40" height="7"
                      rx="3" fill="#c7d2fe"/>

            </svg>

        </div>

    </section>

    {{-- INDICADORES PRINCIPALES --}}

    <div class="overview-grid">

        @php
            $indicadores = [
                [
                    'titulo' => 'Total de proyectos',
                    'valor' => $totalProyectos,
                    'detalle' => $proyectosAgendados.' agendados',
                    'clase' => 'purple',
                    'icono' => 'folder'
                ],
                [
                    'titulo' => 'En proceso',
                    'valor' => $proyectosActivos,
                    'detalle' => 'Proyectos activos',
                    'clase' => 'blue',
                    'icono' => 'clock'
                ],
                [
                    'titulo' => 'Finalizados',
                    'valor' => $proyectosFinalizados,
                    'detalle' => 'Proyectos completados',
                    'clase' => 'green',
                    'icono' => 'check'
                ],
                [
                    'titulo' => 'Retrasados',
                    'valor' => $proyectosRetrasados->count(),
                    'detalle' => $tareasRetrasadas->count().' tareas retrasadas',
                    'clase' => 'red',
                    'icono' => 'alert'
                ],
            ];
        @endphp

        @foreach($indicadores as $indicador)

            <article class="overview-card">

                <div class="overview-card-top">

                    <span>{{ $indicador['titulo'] }}</span>

                    <div class="metric-icon {{ $indicador['clase'] }}">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            @if($indicador['icono'] === 'folder')

                                <path d="M3 7h7l2 2h9v11H3Z"/>

                            @elseif($indicador['icono'] === 'clock')

                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>

                            @elseif($indicador['icono'] === 'check')

                                <circle cx="12" cy="12" r="9"/>
                                <path d="m8 12 3 3 5-6"/>

                            @else

                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v6M12 16v1"/>

                            @endif

                        </svg>

                    </div>

                </div>

                <h2>{{ $indicador['valor'] }}</h2>

                <small>{{ $indicador['detalle'] }}</small>

            </article>

        @endforeach

    </div>

    {{-- ALERTAS PRINCIPALES --}}

    @if($totalAlertas > 0 || $totalProximos > 0)

        <section class="panel dashboard-alerts">

            <div class="section-heading">

                <div>
                    <h2>Atención requerida</h2>
                    <p>Revisa las actividades que necesitan seguimiento.</p>
                </div>

            </div>

            @foreach($proyectosRetrasados as $proyecto)

                <a href="{{ route('proyectos.show', $proyecto) }}"
                   class="notification-row notification-danger">

                    <div>

                        <strong>{{ $proyecto->nombre }}</strong>

                        <span>
                            Proyecto retrasado:
                            {{ $proyecto->dias_retraso }} día(s).
                        </span>

                    </div>

                    <span>Ver proyecto</span>

                </a>

            @endforeach

            @foreach($tareasRetrasadas as $tarea)

                <a href="{{ route('proyectos.show', $tarea->proyecto_id) }}"
                   class="notification-row notification-danger">

                    <div>

                        <strong>{{ $tarea->nombre }}</strong>

                        <span>
                            {{ $tarea->proyecto->nombre }}
                            · {{ $tarea->dias_retraso }} día(s) de retraso.
                        </span>

                    </div>

                    <span>Ver tarea</span>

                </a>

            @endforeach

            @foreach($proyectosProximos as $proyecto)

                <a href="{{ route('proyectos.show', $proyecto) }}"
                   class="notification-row notification-warning">

                    <div>

                        <strong>{{ $proyecto->nombre }}</strong>

                        <span>
                            Proyecto próximo a vencer:
                            {{ $proyecto->fecha_limite->format('d/m/Y') }}
                        </span>

                    </div>

                    <span>Ver proyecto</span>

                </a>

            @endforeach

            @foreach($tareasProximas as $tarea)

                <a href="{{ route('proyectos.show', $tarea->proyecto_id) }}"
                   class="notification-row notification-warning">

                    <div>

                        <strong>{{ $tarea->nombre }}</strong>

                        <span>
                            Tarea próxima a vencer:
                            {{ $tarea->fecha_limite->format('d/m/Y') }}
                        </span>

                    </div>

                    <span>Ver tarea</span>

                </a>

            @endforeach

        </section>

    @else

        <div class="dashboard-all-good">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8">

                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>

            </svg>

            <div>

                <strong>Todo está al día</strong>

                <span>
                    No tienes actividades retrasadas ni vencimientos próximos.
                </span>

            </div>

        </div>

    @endif

    {{-- GRÁFICAS --}}

    <div class="analytics-grid">

        {{-- GRÁFICA CIRCULAR --}}

        <section class="panel analytics-panel">

            <div class="section-heading">

                <div>

                    <h2>Estado de las tareas</h2>

                    <p>Distribución de actividades por estado.</p>

                </div>

            </div>

            <div class="donut-layout">

                <div class="donut-chart"
                     style="background: {{ $fondoGrafica }};"
                     role="img"
                     aria-label="Total de tareas: {{ $totalTareas }}">

                    <div class="donut-center">

                        <strong>{{ $totalTareas }}</strong>

                        <span>Tareas totales</span>

                    </div>

                </div>

                <div class="chart-legend">

                    @foreach($datosGrafica as $dato)

                        <div class="legend-item">

                            <span class="legend-dot"
                                  style="background: {{ $dato['color'] }};">
                            </span>

                            <span>{{ $dato['nombre'] }}</span>

                            <strong>{{ $dato['cantidad'] }}</strong>

                        </div>

                    @endforeach

                </div>

            </div>

            <div class="analytics-footer">

                <span>Progreso general</span>

                <strong>{{ $progresoGeneral }}%</strong>

                <progress value="{{ $progresoGeneral }}" max="100">
                </progress>

                <small>
                    {{ $tareasFinalizadas }} de {{ $totalTareas }}
                    tareas completadas.
                </small>

            </div>

        </section>

        {{-- GRÁFICA DE HORAS --}}

        <section class="panel analytics-panel">

            <div class="section-heading">

                <div>

                    <h2>Control de horas</h2>

                    <p>Tiempo estimado frente al tiempo registrado.</p>

                </div>

            </div>

            <div class="hours-chart">

                <div class="hours-column">

                    <strong>
                        {{ number_format($totalHorasEstimadas, 2) }} h
                    </strong>

                    <div class="hours-track">

                        <div class="hours-bar estimated"
                             style="height: {{ $porcentajeEstimadas }}%;">
                        </div>

                    </div>

                    <span>Estimadas</span>

                </div>

                <div class="hours-column">

                    <strong>
                        {{ number_format($totalHorasReales, 2) }} h
                    </strong>

                    <div class="hours-track">

                        <div class="hours-bar actual"
                             style="height: {{ $porcentajeReales }}%;">
                        </div>

                    </div>

                    <span>Reales</span>

                </div>

            </div>

            <div class="analytics-footer">

                @if($tareasFinalizadas === 0)

                    <small>
                        Finaliza una tarea para comparar su rendimiento.
                    </small>

                @elseif($diferenciaHoras > 0)

                    <span class="text-danger">

                        {{ number_format($diferenciaHoras, 2) }}
                        horas adicionales en tareas finalizadas.

                    </span>

                @elseif($diferenciaHoras < 0)

                    <span class="text-success">

                        {{ number_format(abs($diferenciaHoras), 2) }}
                        horas ahorradas en tareas finalizadas.

                    </span>

                @else

                    <span class="text-success">
                        Las horas de tareas finalizadas coinciden
                        con las estimaciones.
                    </span>

                @endif

            </div>

        </section>

    </div>

    {{-- PROYECTOS --}}

    <section class="panel">

        <div class="section-heading">

            <div>

                <h2>Mis proyectos</h2>

                <p>
                    {{ $proyectosComoEncargado }} como encargado
                    · {{ $proyectosComoColaborador }} como colaborador
                </p>

            </div>

            <a href="{{ route('proyectos.index') }}"
               class="section-link">

                Ver todos &rarr;

            </a>

        </div>

        <div class="modern-projects-grid">

            @forelse($proyectos as $proyecto)

                <article class="modern-project-card
                    {{ $proyecto->retrasado ? 'project-overdue' : '' }}">

                    <div class="modern-project-top">

                        <div class="metric-icon purple">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path d="M3 7h7l2 2h9v11H3Z"/>

                            </svg>

                        </div>

                        <span class="status status-{{ $proyecto->status }}">

                            {{ $proyecto->status_texto }}

                        </span>

                    </div>

                    <h3>

                        <a href="{{ route('proyectos.show', $proyecto) }}">

                            {{ $proyecto->nombre }}

                        </a>

                    </h3>

                    <p class="project-description">

                        {{ \Illuminate\Support\Str::limit($proyecto->descripcion, 110) }}

                    </p>

                    <div class="project-metadata">

                        <span>Mi participación</span>

                        <strong>

                            {{ $proyecto->encargado_id == $usuario->id
                                ? 'Encargado'
                                : 'Colaborador' }}

                        </strong>

                    </div>

                    <div class="project-metadata">

                        <span>Encargado</span>

                        <strong>

                            {{ $proyecto->encargado->name }}
                            {{ $proyecto->encargado->apellido }}

                        </strong>

                    </div>

                    <div class="project-metadata">

                        <span>Fecha límite</span>

                        <strong>

                            {{ $proyecto->fecha_limite->format('d/m/Y') }}

                        </strong>

                    </div>

                    <div class="project-metadata">

                        <span>Progreso</span>

                        <strong>{{ $proyecto->progreso }}%</strong>

                    </div>

                    <progress value="{{ $proyecto->progreso }}"
                              max="100">
                    </progress>

                    <div class="project-card-footer">

                        <span>

                            {{ $proyecto->tareas->where('status', 'finalizado')->count() }}
                            / {{ $proyecto->tareas->count() }} tareas

                        </span>

                        <span>

                            {{ $proyecto->colaboradores->count() }}
                            colaboradores

                        </span>

                    </div>

                    @if($proyecto->retrasado)

                        <p class="text-danger">
                            Proyecto retrasado.
                        </p>

                    @elseif($proyecto->proximo_vencer)

                        <p class="text-warning">
                            Próximo a vencer.
                        </p>

                    @endif

                    <a href="{{ route('proyectos.show', $proyecto) }}"
                       class="project-open-button">

                        Abrir proyecto &rarr;

                    </a>

                </article>

            @empty

                <div class="empty-state">

                    Todavía no tienes proyectos.

                    <p>

                        <a href="{{ route('proyectos.create') }}">
                            Crear mi primer proyecto
                        </a>

                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- TAREAS PERSONALES --}}

    <section class="panel">

        <div class="section-heading">

            <div>

                <h2>Mis tareas pendientes</h2>

                <p>Actividades asignadas directamente a tu cuenta.</p>

            </div>

        </div>

        <div class="personal-stats">

            <div>

                <strong>{{ $misTareas->count() }}</strong>

                <span>Asignadas</span>

            </div>

            <div>

                <strong>{{ $misTareasPendientes->count() }}</strong>

                <span>Pendientes</span>

            </div>

            <div>

                <strong class="text-success">
                    {{ $misTareasFinalizadas }}
                </strong>

                <span>Finalizadas</span>

            </div>

            <div>

                <strong class="text-danger">
                    {{ $misTareasRetrasadas->count() }}
                </strong>

                <span>Retrasadas</span>

            </div>

        </div>

        @if($misTareasPendientes->isNotEmpty())

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Tarea</th>
                            <th>Proyecto</th>
                            <th>Estado</th>
                            <th>Fecha límite</th>
                            <th>Horas</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($misTareasPendientes as $tarea)

                            <tr class="{{ $tarea->retrasado ? 'tarea-retrasada' : '' }}">

                                <td>

                                    <strong>{{ $tarea->nombre }}</strong>

                                    @if($tarea->retrasado)

                                        <small class="text-danger">
                                            {{ $tarea->dias_retraso }} día(s) de retraso.
                                        </small>

                                    @elseif($tarea->proximo_vencer)

                                        <small class="text-warning">
                                            Próxima a vencer
                                        </small>

                                    @endif

                                </td>

                                <td>{{ $tarea->proyecto->nombre }}</td>

                                <td>

                                    <span class="status status-{{ $tarea->status }}">

                                        {{ $estadosTarea[$tarea->status] ?? $tarea->status }}

                                    </span>

                                </td>

                                <td>
                                    {{ $tarea->fecha_limite->format('d/m/Y') }}
                                </td>

                                <td>

                                    {{ $tarea->horas_reales ?? '0.00' }}
                                    / {{ $tarea->horas_estimadas }} h

                                </td>

                                <td>

                                    @if($tarea->proyecto->status !== 'finalizado')

                                        <a href="{{ route('tareas.edit', [$tarea->proyecto_id, $tarea->id]) }}">

                                            Actualizar

                                        </a>

                                    @endif

                                    <a href="{{ route('proyectos.show', $tarea->proyecto_id) }}">

                                        Ver proyecto

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="modern-empty">

                <div class="metric-icon green">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <rect x="5" y="3" width="14" height="18" rx="2"/>
                        <path d="m8 12 3 3 5-6"/>

                    </svg>

                </div>

                <h3>No tienes tareas pendientes</h3>

                <p>
                    Las actividades que te asignen aparecerán aquí.
                </p>

            </div>

        @endif

    </section>

    {{-- RESUMEN PERSONAL Y ACTIVIDAD --}}

    <div class="analytics-grid bottom-grid">

        <section class="panel">

            <div class="section-heading">

                <div>

                    <h2>Mi rendimiento</h2>

                    <p>Resumen de tus actividades asignadas.</p>

                </div>

            </div>

            <div class="performance-item">

                <span>Horas estimadas</span>

                <strong>
                    {{ number_format($misHorasEstimadas, 2) }} h
                </strong>

            </div>

            <div class="performance-item">

                <span>Horas reales registradas</span>

                <strong>
                    {{ number_format($misHorasReales, 2) }} h
                </strong>

            </div>

            <div class="performance-item">

                <span>Tareas finalizadas</span>

                <strong>{{ $misTareasFinalizadas }}</strong>

            </div>

            <div class="performance-item">

                <span>Tareas sin asignar en mis proyectos</span>

                <strong>{{ $tareasSinAsignar }}</strong>

            </div>

        </section>

        <section class="panel">

            <div class="section-heading">

                <div>

                    <h2>Actividad reciente</h2>

                    <p>Últimos movimientos de tus proyectos.</p>

                </div>

            </div>

            <div class="activity-timeline">

                @forelse($actividadReciente as $actividad)

                    <article class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div class="timeline-content">

                            <strong>{{ $actividad->accion }}</strong>

                            <span class="timeline-user">
                                {{ $actividad->nombre_usuario }}
                            </span>

                            <p>{{ $actividad->descripcion }}</p>

                            <div class="timeline-footer">

                                <small>
                                    {{ $actividad->created_at->format('d/m/Y H:i') }}
                                </small>

                                <a href="{{ route('proyectos.show', $actividad->proyecto_id) }}">

                                    Ver proyecto

                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty-state">

                        No hay actividad reciente.

                    </div>

                @endforelse

            </div>

        </section>

    </div>

</div>

@endsection