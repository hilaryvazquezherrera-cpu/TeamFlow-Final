@extends('layouts.app')

@section('title', 'Proyectos')

@section('content')

<div class="tf-page-heading">

    <div>
        <span class="tf-eyebrow">ESPACIO DE TRABAJO</span>
        <h1>Mis proyectos</h1>
        <p>Organiza, administra y supervisa tus proyectos de trabajo.</p>
    </div>

    <a href="{{ route('proyectos.create') }}" class="tf-btn tf-btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 5v14M5 12h14"/>
        </svg>
        Nuevo proyecto
    </a>

</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="tf-project-stats">

    <div class="tf-stat">
        <span>Total de proyectos</span>
        <strong>{{ $proyectos->count() }}</strong>
        <small>Proyectos disponibles</small>
    </div>

    <div class="tf-stat tf-stat-blue">
        <span>En proceso</span>
        <strong>{{ $proyectos->where('status', 'en_proceso')->count() }}</strong>
        <small>Proyectos activos</small>
    </div>

    <div class="tf-stat tf-stat-green">
        <span>Finalizados</span>
        <strong>{{ $proyectos->where('status', 'finalizado')->count() }}</strong>
        <small>Proyectos completados</small>
    </div>

    <div class="tf-stat tf-stat-red">
        <span>Retrasados</span>
        <strong>{{ $proyectos->filter(fn($p) => $p->retrasado)->count() }}</strong>
        <small>Requieren atención</small>
    </div>

</div>

<div class="tf-toolbar">

    <div class="tf-filters">

        <button type="button" class="tf-filter active" data-filter="todos">
            Todos
            <span>{{ $proyectos->count() }}</span>
        </button>

        <button type="button" class="tf-filter" data-filter="agendado">
            Agendados
        </button>

        <button type="button" class="tf-filter" data-filter="en_proceso">
            En proceso
        </button>

        <button type="button" class="tf-filter" data-filter="finalizado">
            Finalizados
        </button>

        <button type="button" class="tf-filter" data-filter="retrasado">
            Retrasados
        </button>

    </div>

    <div class="tf-search">

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="11" cy="11" r="7"/>
            <path d="m16 16 5 5"/>
        </svg>

        <input type="search"
               id="buscarProyecto"
               placeholder="Buscar proyecto..."
               aria-label="Buscar proyecto">

    </div>

</div>

<div class="tf-project-grid" id="listaProyectos">

    @forelse($proyectos as $proyecto)

        @php
            $esEncargado = $proyecto->esEncargado($usuario);

            $integrantes = collect([$proyecto->encargado])
                ->merge($proyecto->colaboradores)
                ->filter()
                ->unique('id')
                ->values();

            $progreso = max(0, min(100, (float) $proyecto->progreso));
        @endphp

        <article class="tf-project-card {{ $proyecto->retrasado ? 'tf-project-overdue' : '' }}"
                 data-status="{{ $proyecto->status }}"
                 data-retrasado="{{ $proyecto->retrasado ? '1' : '0' }}"
                 data-search="{{ $proyecto->nombre }} {{ $proyecto->descripcion }} {{ $proyecto->encargado->name }} {{ $proyecto->encargado->apellido }}">

            <div class="tf-project-top">

                <div class="tf-project-icon">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 7h7l2 2h9v11H3Z"/>
                        <path d="M3 7V5h7l2 2h7v2"/>
                    </svg>

                </div>

                <span class="tf-status tf-status-{{ $proyecto->status }}">
                    <span class="tf-status-dot"></span>
                    {{ $proyecto->status_texto }}
                </span>

            </div>

            <h2 class="tf-project-name">

                <a href="{{ route('proyectos.show', $proyecto) }}">
                    {{ $proyecto->nombre }}
                </a>

            </h2>

            <p class="tf-project-description">
                {{ $proyecto->descripcion }}
            </p>

            <div class="tf-project-role">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6Z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>

                <span>
                    Mi rol:
                    <strong>{{ $esEncargado ? 'Encargado' : 'Colaborador' }}</strong>
                </span>

            </div>

            <div class="tf-project-divider"></div>

            <div class="tf-progress-heading">
                <span>Progreso del proyecto</span>
                <strong>{{ $progreso }}%</strong>
            </div>

            <div class="tf-progress-track"
                 role="progressbar"
                 aria-label="Progreso del proyecto"
                 aria-valuenow="{{ $progreso }}"
                 aria-valuemin="0"
                 aria-valuemax="100">

                <div class="tf-progress-fill"
                     style="width: {{ $progreso }}%">
                </div>

            </div>

            <div class="tf-project-dates">

                <div>

                    <span>Fecha de inicio</span>

                    <strong>
                        {{ $proyecto->fecha_inicio->format('d/m/Y') }}
                    </strong>

                </div>

                <div>

                    <span>Fecha límite</span>

                    <strong>
                        {{ $proyecto->fecha_limite->format('d/m/Y') }}
                    </strong>

                </div>

            </div>

            <div class="tf-project-team">

                <div class="tf-team-members">

                    <div class="tf-avatar-stack">

                        @foreach($integrantes->take(4) as $integrante)

                            <div class="tf-avatar"
                                 title="{{ $integrante->name }} {{ $integrante->apellido }}">

                                {{ mb_strtoupper(mb_substr($integrante->name, 0, 1) . mb_substr($integrante->apellido ?? '', 0, 1)) }}

                            </div>

                        @endforeach

                        @if($integrantes->count() > 4)

                            <div class="tf-avatar">
                                +{{ $integrantes->count() - 4 }}
                            </div>

                        @endif

                    </div>

                    <span>
                        {{ $integrantes->count() }}
                        {{ $integrantes->count() === 1 ? 'integrante' : 'integrantes' }}
                    </span>

                </div>

                <span class="tf-task-count">
                    {{ $proyecto->tareas_count }}
                    {{ $proyecto->tareas_count === 1 ? 'tarea' : 'tareas' }}
                </span>

            </div>

            <div class="tf-delivery">

                @if($proyecto->status === 'finalizado')

                    <span class="tf-delivery-success">
                        <span class="tf-status-dot"></span>
                        Proyecto finalizado
                    </span>

                @elseif($proyecto->retrasado)

                    <span class="tf-delivery-danger">
                        <span class="tf-status-dot"></span>
                        {{ $proyecto->dias_retraso }} día(s) de retraso
                    </span>

                @elseif($proyecto->proximo_vencer)

                    <span class="tf-delivery-warning">
                        <span class="tf-status-dot"></span>
                        Próximo a vencer
                    </span>

                @else

                    <span class="tf-delivery-success">
                        <span class="tf-status-dot"></span>
                        En tiempo
                    </span>

                @endif

            </div>

            <div class="tf-project-actions">

                <a href="{{ route('proyectos.show', $proyecto) }}"
                   class="tf-btn tf-btn-primary tf-view-project">

                    Ver proyecto

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>

                </a>

                @if($esEncargado)

                    <a href="{{ route('proyectos.edit', $proyecto) }}"
                       class="tf-icon-btn tf-edit-btn"
                       title="Editar proyecto"
                       aria-label="Editar proyecto">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="m14 5 5 5M4 20l5-1 12-12-5-5L4 14Z"/>
                        </svg>

                    </a>

                    <form action="{{ route('proyectos.destroy', $proyecto) }}"
                          method="POST"
                          onsubmit="return confirm('¿Seguro que deseas eliminar este proyecto, sus tareas y su historial?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="tf-icon-btn tf-delete-btn"
                                title="Eliminar proyecto"
                                aria-label="Eliminar proyecto">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>
                            </svg>

                        </button>

                    </form>

                @endif

            </div>

        </article>

    @empty

        <div class="tf-empty-state">

            <div class="tf-empty-icon">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M3 7h7l2 2h9v11H3Z"/>
                </svg>

            </div>

            <h2>Todavía no tienes proyectos</h2>

            <p>Crea tu primer proyecto y comienza a organizar tus actividades.</p>

            <a href="{{ route('proyectos.create') }}" class="tf-btn tf-btn-primary">
                Crear mi primer proyecto
            </a>

        </div>

    @endforelse

</div>

<div class="tf-empty-state" id="sinProyectos" hidden>

    <div class="tf-empty-icon">

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="11" cy="11" r="7"/>
            <path d="m16 16 5 5"/>
        </svg>

    </div>

    <h2>No se encontraron proyectos</h2>

    <p>Prueba con otro nombre o selecciona un filtro diferente.</p>

    <button type="button" class="tf-btn tf-btn-secondary" id="limpiarFiltros">
        Limpiar filtros
    </button>

</div>

<script>

    const tfProjectCards = document.querySelectorAll('.tf-project-card');
    const tfProjectFilters = document.querySelectorAll('.tf-filter');
    const tfProjectSearch = document.getElementById('buscarProyecto');
    const tfNoProjects = document.getElementById('sinProyectos');
    const tfClearFilters = document.getElementById('limpiarFiltros');

    let tfCurrentFilter = 'todos';

    function tfNormalizeProject(texto) {

        return texto.toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');

    }

    function tfFilterProjects() {

        const busqueda = tfNormalizeProject(tfProjectSearch.value.trim());

        let visibles = 0;

        tfProjectCards.forEach(function(card) {

            const coincideBusqueda = tfNormalizeProject(
                card.dataset.search
            ).includes(busqueda);

            let coincideEstado = tfCurrentFilter === 'todos'
                || card.dataset.status === tfCurrentFilter;

            if (tfCurrentFilter === 'retrasado') {

                coincideEstado = card.dataset.retrasado === '1';

            }

            const mostrar = coincideBusqueda && coincideEstado;

            card.hidden = !mostrar;

            if (mostrar) {

                visibles++;

            }

        });

        tfNoProjects.hidden = visibles !== 0 || tfProjectCards.length === 0;

    }

    tfProjectFilters.forEach(function(button) {

        button.addEventListener('click', function() {

            tfProjectFilters.forEach(function(item) {

                item.classList.remove('active');

            });

            button.classList.add('active');

            tfCurrentFilter = button.dataset.filter;

            tfFilterProjects();

        });

    });

    tfProjectSearch.addEventListener('input', tfFilterProjects);

    tfClearFilters.addEventListener('click', function() {

        tfProjectSearch.value = '';

        tfCurrentFilter = 'todos';

        tfProjectFilters.forEach(function(button) {

            button.classList.toggle(
                'active',
                button.dataset.filter === 'todos'
            );

        });

        tfFilterProjects();

    });

</script>

@endsection