<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Historial;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        // PROYECTOS A LOS QUE TIENE ACCESO EL USUARIO.

        $proyectos = Proyecto::with([
            'encargado',
            'colaboradores',
            'tareas'
        ])
        ->where(function ($query) use ($usuario) {

            $query->where('encargado_id', $usuario->id)
                ->orWhereHas('colaboradores', function ($subquery) use ($usuario) {

                    $subquery->where('users.id', $usuario->id);

                });

        })
        ->orderBy('fecha_limite')
        ->get();

        $proyectosIds = $proyectos->pluck('id');

        // TAREAS DE LOS PROYECTOS PERMITIDOS.

        $tareas = Tarea::with(['proyecto', 'encargado'])
            ->whereIn('proyecto_id', $proyectosIds)
            ->orderBy('fecha_limite')
            ->get();

        // ESTADÍSTICAS DE PROYECTOS.

        $totalProyectos = $proyectos->count();

        $proyectosAgendados = $proyectos
            ->where('status', 'agendado')
            ->count();

        $proyectosActivos = $proyectos
            ->where('status', 'en_proceso')
            ->count();

        $proyectosFinalizados = $proyectos
            ->where('status', 'finalizado')
            ->count();

        $proyectosComoEncargado = $proyectos
            ->where('encargado_id', $usuario->id)
            ->count();

        $proyectosComoColaborador = $totalProyectos
            - $proyectosComoEncargado;

        // ESTADÍSTICAS DE TAREAS.

        $totalTareas = $tareas->count();

        $tareasAgendadas = $tareas
            ->where('status', 'agendado')
            ->count();

        $tareasEnProceso = $tareas
            ->where('status', 'en_proceso')
            ->count();

        $tareasEnRevision = $tareas
            ->where('status', 'en_revision')
            ->count();

        $tareasFinalizadas = $tareas
            ->where('status', 'finalizado')
            ->count();

        $tareasSinAsignar = $tareas
            ->whereNull('encargado_id')
            ->where('status', '!=', 'finalizado')
            ->count();

        // PROGRESO GENERAL.

        $progresoGeneral = $totalTareas > 0
            ? round(($tareasFinalizadas / $totalTareas) * 100)
            : 0;

        // ALERTAS DE RETRASO.

        $tareasRetrasadas = $tareas->filter(function ($tarea) {

            return $tarea->retrasado;

        });

        $proyectosRetrasados = $proyectos->filter(function ($proyecto) {

            return $proyecto->retrasado;

        });

        // PRÓXIMOS VENCIMIENTOS.

        $tareasProximas = $tareas->filter(function ($tarea) {

            return $tarea->proximo_vencer;

        });

        $proyectosProximos = $proyectos->filter(function ($proyecto) {

            return $proyecto->proximo_vencer;

        });

        // TAREAS ASIGNADAS AL USUARIO ACTUAL.

        $misTareas = $tareas
            ->where('encargado_id', $usuario->id);

        $misTareasPendientes = $misTareas
            ->where('status', '!=', 'finalizado');

        $misTareasFinalizadas = $misTareas
            ->where('status', 'finalizado')
            ->count();

        $misTareasRetrasadas = $misTareas
            ->filter(function ($tarea) {

                return $tarea->retrasado;

            });

        // RESUMEN GENERAL DE HORAS.

        $totalHorasEstimadas = $tareas
            ->sum('horas_estimadas');

        $totalHorasReales = $tareas
            ->sum('horas_reales');

        // COMPARAR HORAS DE TAREAS FINALIZADAS.

        $tareasCompletadas = $tareas
            ->where('status', 'finalizado');

        $horasEstimadasFinalizadas = $tareasCompletadas
            ->sum('horas_estimadas');

        $horasRealesFinalizadas = $tareasCompletadas
            ->sum('horas_reales');

        $diferenciaHoras = $horasRealesFinalizadas
            - $horasEstimadasFinalizadas;

        // HORAS PERSONALES.

        $misHorasEstimadas = $misTareas
            ->sum('horas_estimadas');

        $misHorasReales = $misTareas
            ->sum('horas_reales');

        // ACTIVIDAD RECIENTE DE PROYECTOS PERMITIDOS.

        $actividadReciente = Historial::whereIn(
            'proyecto_id',
            $proyectosIds
        )
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->limit(10)
        ->get();

        // ENVIAR INFORMACIÓN A LA VISTA.

        return view('dashboard', compact(

            'usuario',
            'proyectos',
            'tareas',

            'totalProyectos',
            'proyectosAgendados',
            'proyectosActivos',
            'proyectosFinalizados',
            'proyectosComoEncargado',
            'proyectosComoColaborador',

            'totalTareas',
            'tareasAgendadas',
            'tareasEnProceso',
            'tareasEnRevision',
            'tareasFinalizadas',
            'tareasSinAsignar',
            'progresoGeneral',

            'tareasRetrasadas',
            'proyectosRetrasados',
            'tareasProximas',
            'proyectosProximos',

            'misTareas',
            'misTareasPendientes',
            'misTareasFinalizadas',
            'misTareasRetrasadas',

            'totalHorasEstimadas',
            'totalHorasReales',
            'horasEstimadasFinalizadas',
            'horasRealesFinalizadas',
            'diferenciaHoras',

            'misHorasEstimadas',
            'misHorasReales',

            'actividadReciente'

        ));
    }
}