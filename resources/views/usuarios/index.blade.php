@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="tf-page-heading">

    <div>
        <span class="tf-eyebrow">COMUNIDAD TEAMFLOW</span>
        <h1>Directorio de usuarios</h1>
        <p>Consulta y conoce a los integrantes de tu espacio de trabajo.</p>
    </div>

    <a href="{{ route('usuarios.edit', Auth::id()) }}"
       class="tf-btn tf-btn-primary">

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
            <circle cx="12" cy="7" r="4"/>
            <path d="M4 22v-3a8 8 0 0 1 16 0v3"/>
        </svg>

        Mi perfil

    </a>

</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="tf-user-stats">

    <div class="tf-user-stat">

        <div class="tf-user-stat-icon">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <circle cx="9" cy="7" r="3"/>
                <path d="M3 21v-3a6 6 0 0 1 12 0v3"/>
                <path d="M16 4a3 3 0 0 1 0 6M18 14a5 5 0 0 1 3 5v2"/>
            </svg>

        </div>

        <div>
            <span>Usuarios registrados</span>
            <strong>{{ $usuarios->count() }}</strong>
        </div>

    </div>

    <div class="tf-user-stat">

        <div class="tf-user-stat-icon tf-user-stat-green">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="7" r="4"/>
                <path d="M4 22v-3a8 8 0 0 1 16 0v3"/>
            </svg>

        </div>

        <div>
            <span>Otros integrantes</span>
            <strong>{{ $usuarios->where('id', '!=', Auth::id())->count() }}</strong>
        </div>

    </div>

    <div class="tf-user-stat">

        <div class="tf-user-stat-icon tf-user-stat-blue">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <rect x="5" y="10" width="14" height="11" rx="2"/>
                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
            </svg>

        </div>

        <div>
            <span>Privacidad</span>
            <strong class="tf-privacy-text">Protegida</strong>
        </div>

    </div>

</div>

<section class="tf-directory">

    <div class="tf-directory-header">

        <div>
            <h2>Integrantes de TeamFlow</h2>
            <p>Consulta los usuarios registrados en la plataforma.</p>
        </div>

        <div class="tf-search">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 5 5"/>
            </svg>

            <input type="search"
                   id="buscarUsuario"
                   placeholder="Buscar nombre o usuario..."
                   aria-label="Buscar usuario">

        </div>

    </div>

    <div class="tf-directory-table-wrap">

        <table class="tf-directory-table">

            <thead>

                <tr>
                    <th>Integrante</th>
                    <th>Nombre de usuario</th>
                    <th>Correo electrónico</th>
                    <th>Teléfono</th>
                    <th>Tipo de cuenta</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                @forelse($usuarios as $usuario)

                    @php
                        $esMiCuenta = Auth::id() === $usuario->id;

                        $inicialesUsuario = mb_strtoupper(
                            mb_substr($usuario->name, 0, 1) .
                            mb_substr($usuario->apellido ?? '', 0, 1)
                        );
                    @endphp

                    <tr class="tf-user-row"
                        data-search="{{ $usuario->name }} {{ $usuario->apellido }} {{ $usuario->username }}">

                        <td>

                            <div class="tf-user-cell">

                                <div class="tf-user-avatar {{ $esMiCuenta ? 'tf-user-avatar-own' : '' }}">
                                    {{ $inicialesUsuario }}
                                </div>

                                <div class="tf-user-name">

                                    <strong>
                                        {{ $usuario->name }}
                                        {{ $usuario->apellido }}
                                    </strong>

                                    <small>Usuario #{{ $usuario->id }}</small>

                                </div>

                            </div>

                        </td>

                        <td>

                            <span class="tf-username">
                                {{ '@' . $usuario->username }}
                            </span>

                        </td>

                        <td>

                            @if($esMiCuenta)

                                {{ $usuario->email }}

                            @else

                                <span class="tf-private">

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    </svg>

                                    Privado

                                </span>

                            @endif

                        </td>

                        <td>

                            @if($esMiCuenta)

                                {{ $usuario->telefono }}

                            @else

                                <span class="tf-private">

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    </svg>

                                    Privado

                                </span>

                            @endif

                        </td>

                        <td>

                            @if($esMiCuenta)

                                <span class="tf-status tf-status-own">
                                    <span class="tf-status-dot"></span>
                                    Mi cuenta
                                </span>

                            @else

                                <span class="tf-status tf-status-agendado">
                                    Integrante
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($esMiCuenta)

                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                   class="tf-btn tf-btn-secondary tf-profile-btn">

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="m14 5 5 5M4 20l5-1 12-12-5-5L4 14Z"/>
                                    </svg>

                                    Editar perfil

                                </a>

                            @else

                                <span class="tf-no-actions">Sin acciones</span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6">

                            <div class="tf-empty-state">
                                <h2>No hay usuarios registrados</h2>
                                <p>Los integrantes aparecerán en este directorio.</p>
                            </div>

                        </td>

                    </tr>

                @endforelse

                <tr id="sinUsuarios" hidden>

                    <td colspan="6">

                        <div class="tf-empty-state">

                            <div class="tf-empty-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path d="m16 16 5 5"/>
                                </svg>

                            </div>

                            <h2>No se encontraron usuarios</h2>

                            <p>Intenta buscar con otro nombre o nombre de usuario.</p>

                        </div>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

    <div class="tf-directory-footer">

        <span id="contadorUsuarios">
            Mostrando {{ $usuarios->count() }} de {{ $usuarios->count() }} usuarios
        </span>

        <span>Directorio de TeamFlow</span>

    </div>

</section>

<div class="tf-privacy-notice">

    <div class="tf-privacy-icon">

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
            <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6Z"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>

    </div>

    <div>

        <strong>Tu privacidad es importante</strong>

        <p>
            Los datos personales, como el correo electrónico y el teléfono,
            únicamente son visibles para el propietario de cada cuenta.
        </p>

    </div>

</div>

<script>

    const tfUserSearch = document.getElementById('buscarUsuario');
    const tfUserRows = document.querySelectorAll('.tf-user-row');
    const tfNoUsers = document.getElementById('sinUsuarios');
    const tfUserCount = document.getElementById('contadorUsuarios');

    function tfNormalizeUser(texto) {

        return texto.toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');

    }

    tfUserSearch.addEventListener('input', function() {

        const busqueda = tfNormalizeUser(
            tfUserSearch.value.trim().replace(/^@/, '')
        );

        let visibles = 0;

        tfUserRows.forEach(function(row) {

            const coincide = tfNormalizeUser(
                row.dataset.search
            ).includes(busqueda);

            row.hidden = !coincide;

            if (coincide) {

                visibles++;

            }

        });

        tfNoUsers.hidden = visibles !== 0 || tfUserRows.length === 0;

        tfUserCount.textContent = 'Mostrando '
            + visibles
            + ' de '
            + tfUserRows.length
            + ' usuarios';

    });

</script>

@endsection