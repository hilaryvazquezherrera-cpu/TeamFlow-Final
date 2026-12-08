<?php

namespace App\Http\Controllers;

use App\Models\Historial;
use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProyectoController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        $proyectos = Proyecto::with(['encargado', 'colaboradores'])
            ->withCount('tareas')
            ->where(function ($query) use ($usuario) {
                $query->where('encargado_id', $usuario->id)
                    ->orWhereHas('colaboradores', function ($subquery) use ($usuario) {
                        $subquery->where('users.id', $usuario->id);
                    });
            })
            ->orderBy('fecha_limite')
            ->get();

        return view(
            'proyectos.index',
            compact('proyectos', 'usuario')
        );
    }

    public function create()
    {
        return view('proyectos.crear');
    }

    public function store(Request $request)
    {
        $datos = $this->validarProyecto(
            $request,
            ['agendado', 'en_proceso']
        );

        $proyecto = DB::transaction(function () use ($datos) {

            $proyecto = new Proyecto();

            $proyecto->nombre = $datos['nombre'];
            $proyecto->descripcion = $datos['descripcion'];
            $proyecto->status = $datos['status'];
            $proyecto->encargado_id = Auth::id();
            $proyecto->fecha_inicio = $datos['fecha_inicio'];
            $proyecto->fecha_limite = $datos['fecha_limite'];

            $proyecto->save();

            Historial::registrar(
                $proyecto->id,
                'Creación de proyecto',
                "Se creó el proyecto '{$proyecto->nombre}' con estado '"
                    . $proyecto->status_texto . "'."
            );

            return $proyecto;
        });

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto creado correctamente.');
    }

    public function show(Proyecto $proyecto)
    {
        abort_unless(
            $proyecto->tieneAcceso(Auth::user()),
            403
        );

        $proyecto->load([
            'encargado',
            'colaboradores',
            'tareas.encargado',
            'historial' => function ($query) {
                $query->orderByDesc('created_at')
                    ->orderByDesc('id');
            },
        ]);

        $usuariosDisponibles = collect();

        if ($proyecto->esEncargado(Auth::user())) {

            $usuariosDisponibles = User::where(
                'id',
                '!=',
                $proyecto->encargado_id
            )
            ->whereNotIn(
                'id',
                $proyecto->colaboradores->pluck('id')
            )
            ->orderBy('name')
            ->get();
        }

        return view(
            'proyectos.mostrar',
            compact('proyecto', 'usuariosDisponibles')
        );
    }

    public function edit(Proyecto $proyecto)
    {
        abort_unless(
            $proyecto->esEncargado(Auth::user()),
            403
        );

        return view(
            'proyectos.editar',
            compact('proyecto')
        );
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        abort_unless(
            $proyecto->esEncargado(Auth::user()),
            403
        );

        // VALIDAR LOS DATOS DEL FORMULARIO.

        try {

            $datos = $this->validarProyecto(
                $request,
                array_keys(Proyecto::ESTADOS)
            );

        } catch (ValidationException $exception) {

            throw $exception->redirectTo(
                route('proyectos.edit', $proyecto)
            );

        }

        DB::transaction(function () use ($proyecto, $datos) {

            // BLOQUEAR EL PROYECTO DURANTE LA ACTUALIZACIÓN.

            $proyecto = Proyecto::lockForUpdate()
                ->findOrFail($proyecto->id);

            abort_unless(
                $proyecto->esEncargado(Auth::user()),
                403
            );

            // VALIDAR LA FINALIZACIÓN DEL PROYECTO.

            if (
                $datos['status'] === 'finalizado'
                && $proyecto->tareas()
                    ->where('status', '!=', 'finalizado')
                    ->exists()
            ) {

                throw ValidationException::withMessages([
                    'status' =>
                        'No se puede finalizar el proyecto mientras tenga tareas sin finalizar.',
                ])->redirectTo(
                    route('proyectos.edit', $proyecto)
                );

            }

            // VALIDAR LA NUEVA FECHA DE INICIO.

            $tareaInicio = $proyecto->tareas()
                ->whereDate(
                    'fecha_inicio',
                    '<',
                    $datos['fecha_inicio']
                )
                ->orderBy('fecha_inicio')
                ->first();

            // VALIDAR LA NUEVA FECHA LÍMITE.

            $tareaLimite = $proyecto->tareas()
                ->whereDate(
                    'fecha_limite',
                    '>',
                    $datos['fecha_limite']
                )
                ->orderByDesc('fecha_limite')
                ->first();

            $errores = [];

            if ($tareaInicio) {

                $fecha = $tareaInicio->fecha_inicio
                    ->format('d/m/Y');

                $errores['fecha_inicio'] =
                    "No se puede cambiar la fecha de inicio del proyecto, "
                    . "porque la tarea '{$tareaInicio->nombre}' "
                    . "comienza el {$fecha}.";

            }

            if ($tareaLimite) {

                $fecha = $tareaLimite->fecha_limite
                    ->format('d/m/Y');

                $errores['fecha_limite'] =
                    "No se puede cambiar la fecha límite del proyecto, "
                    . "porque la tarea '{$tareaLimite->nombre}' "
                    . "termina el {$fecha}.";

            }

            // DETENER LA ACTUALIZACIÓN SI EXISTEN CONFLICTOS.

            if (!empty($errores)) {

                throw ValidationException::withMessages($errores)
                    ->redirectTo(
                        route('proyectos.edit', $proyecto)
                    );

            }

            // GUARDAR INFORMACIÓN ANTERIOR.

            $estadoAnterior = $proyecto->status;

            $fechaInicioAnterior = $proyecto->fecha_inicio
                ->toDateString();

            $fechaLimiteAnterior = $proyecto->fecha_limite
                ->toDateString();

            $huboCambiosGenerales =
                $proyecto->nombre !== $datos['nombre']
                || $proyecto->descripcion !== $datos['descripcion']
                || $fechaInicioAnterior !== $datos['fecha_inicio']
                || $fechaLimiteAnterior !== $datos['fecha_limite'];

            // ACTUALIZAR INFORMACIÓN DEL PROYECTO.

            $proyecto->nombre = $datos['nombre'];
            $proyecto->descripcion = $datos['descripcion'];
            $proyecto->status = $datos['status'];
            $proyecto->fecha_inicio = $datos['fecha_inicio'];
            $proyecto->fecha_limite = $datos['fecha_limite'];

            // CONTROLAR LA FECHA DE FINALIZACIÓN.

            if (
                $datos['status'] === 'finalizado'
                && $estadoAnterior !== 'finalizado'
            ) {

                $proyecto->fecha_finalizacion = now();

            } elseif ($datos['status'] !== 'finalizado') {

                $proyecto->fecha_finalizacion = null;

            }

            $proyecto->save();

            // REGISTRAR CAMBIOS DE ESTADO.

            if ($estadoAnterior !== $proyecto->status) {

                $anteriorTexto =
                    Proyecto::ESTADOS[$estadoAnterior]
                    ?? $estadoAnterior;

                $nuevoTexto = $proyecto->status_texto;

                Historial::registrar(
                    $proyecto->id,
                    'Cambio de estado',
                    "El estado del proyecto cambió de "
                        . "'{$anteriorTexto}' a '{$nuevoTexto}'."
                );

            }

            // REGISTRAR MODIFICACIONES GENERALES.

            if ($huboCambiosGenerales) {

                Historial::registrar(
                    $proyecto->id,
                    'Modificación de proyecto',
                    "Se actualizó la información del proyecto "
                        . "'{$proyecto->nombre}'."
                );

            }

            // REGISTRAR CAMBIO DE FECHA DE INICIO.

            if ($fechaInicioAnterior !== $datos['fecha_inicio']) {

                Historial::registrar(
                    $proyecto->id,
                    'Cambio de fecha de inicio',
                    "La fecha de inicio del proyecto cambió de "
                        . "{$fechaInicioAnterior} a "
                        . "{$datos['fecha_inicio']}."
                );

            }

            // REGISTRAR CAMBIO DE FECHA LÍMITE.

            if ($fechaLimiteAnterior !== $datos['fecha_limite']) {

                Historial::registrar(
                    $proyecto->id,
                    'Cambio de fecha límite',
                    "La fecha límite del proyecto cambió de "
                        . "{$fechaLimiteAnterior} a "
                        . "{$datos['fecha_limite']}."
                );

            }

        });

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Proyecto $proyecto)
    {
        abort_unless(
            $proyecto->esEncargado(Auth::user()),
            403
        );

        $proyecto->delete();

        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto eliminado correctamente.');
    }

   private function validarProyecto(
    Request $request,
    array $estadosPermitidos
): array {

    return $request->validate([

        'nombre' => 'required|string|max:255',

        'descripcion' => 'required|string|max:2000',

        'status' => [
            'required',
            Rule::in($estadosPermitidos),
        ],

        'fecha_inicio' => 'required|date_format:Y-m-d',

        'fecha_limite' => 'required|date_format:Y-m-d|after_or_equal:fecha_inicio',

    ], [

        'nombre.required' =>
            'El nombre del proyecto es obligatorio.',

        'nombre.string' =>
            'El nombre del proyecto debe ser un texto válido.',

        'nombre.max' =>
            'El nombre del proyecto no debe exceder 255 caracteres.',

        'descripcion.required' =>
            'La descripción del proyecto es obligatoria.',

        'descripcion.string' =>
            'La descripción debe ser un texto válido.',

        'descripcion.max' =>
            'La descripción no debe exceder 2000 caracteres.',

        'status.required' =>
            'Debes seleccionar el estado del proyecto.',

        'status.in' =>
            'El estado seleccionado no es válido.',

        'fecha_inicio.required' =>
            'La fecha de inicio es obligatoria.',

        'fecha_inicio.date_format' =>
            'La fecha de inicio no es válida.',

        'fecha_limite.required' =>
            'La fecha límite es obligatoria.',

        'fecha_limite.date_format' =>
            'La fecha límite no es válida.',

        'fecha_limite.after_or_equal' =>
            'La fecha límite no puede ser anterior a la fecha de inicio.',

    ]);
}
}