<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use App\Models\Historial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TareaController extends Controller
{
    public function create(Proyecto $proyecto)
    {
        abort_unless(
            $proyecto->esEncargado(Auth::user()),
            403
        );

        abort_if($proyecto->status === 'finalizado', 403);

        $usuarios = $proyecto->colaboradores()
            ->orderBy('name')
            ->get();

        return view(
            'tareas.crear',
            compact('proyecto', 'usuarios')
        );
    }

    public function store(Request $request, Proyecto $proyecto)
    {
        DB::transaction(function () use ($request, $proyecto) {

            $proyecto = Proyecto::lockForUpdate()
                ->findOrFail($proyecto->id);

            abort_unless(
                $proyecto->esEncargado(Auth::user()),
                403
            );

            abort_if($proyecto->status === 'finalizado', 403);

            $datos = $this->validarTarea($request, $proyecto);

            $tarea = $proyecto->tareas()->create([
                ...$datos,
                'status' => 'agendado',
            ]);

            Historial::registrar(
                $proyecto->id,
                'Creación de tarea',
                "Se creó la tarea '{$tarea->nombre}'."
            );

            if ($tarea->encargado_id !== null) {

                Historial::registrar(
                    $proyecto->id,
                    'Asignación de tarea',
                    "Se asignó la tarea '{$tarea->nombre}' a {$tarea->encargado->name}."
                );
            }
        });

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Tarea creada correctamente.');
    }

    public function edit(Proyecto $proyecto, Tarea $tarea)
    {
        $this->verificarTarea($proyecto, $tarea);

        $esEncargado = $proyecto->esEncargado(Auth::user());

        $esResponsable =
            (int) $tarea->encargado_id === (int) Auth::id();

        abort_unless(
            $esEncargado || $esResponsable,
            403
        );

        abort_if($proyecto->status === 'finalizado', 403);

        abort_if(
            !$esEncargado && $tarea->status === 'finalizado',
            403
        );

        $usuarios = $proyecto->colaboradores()
            ->orderBy('name')
            ->get();

        return view(
            'tareas.editar',
            compact(
                'proyecto',
                'tarea',
                'usuarios',
                'esEncargado',
                'esResponsable'
            )
        );
    }

    public function update(
        Request $request,
        Proyecto $proyecto,
        Tarea $tarea
    ) {
        $this->verificarTarea($proyecto, $tarea);

        DB::transaction(function () use (
            $request,
            $proyecto,
            $tarea
        ) {

            $proyecto = Proyecto::lockForUpdate()
                ->findOrFail($proyecto->id);

            $tarea = $proyecto->tareas()
                ->lockForUpdate()
                ->findOrFail($tarea->id);

            $this->verificarTarea($proyecto, $tarea);

            abort_if($proyecto->status === 'finalizado', 403);

            $esEncargado = $proyecto->esEncargado(Auth::user());

            $esResponsable =
                (int) $tarea->encargado_id === (int) Auth::id();

            abort_unless(
                $esEncargado || $esResponsable,
                403
            );

            abort_if(
                !$esEncargado && $tarea->status === 'finalizado',
                403
            );

            $estadoAnterior = $tarea->status;
            $encargadoAnterior = $tarea->encargado_id;
            $horasAnteriores = $tarea->horas_reales;

            $estados = [
                'agendado',
                'en_proceso',
                'en_revision',
            ];

            if ($esEncargado) {
                $estados[] = 'finalizado';
            }

            $avance = $request->validate([

                'status' => [
                    'required',
                    Rule::in($estados),
                ],

                'horas_reales' => [
                    'nullable',
                    'required_if:status,finalizado',
                    'numeric',
                    'min:0',
                    'max:999999.99',
                    'decimal:0,2',
                ],

            ], [

                'status.required' =>
                    'Selecciona un estado.',

                'status.in' =>
                    'No tienes permiso para seleccionar ese estado.',

                'horas_reales.required_if' =>
                    'Debes registrar las horas reales para finalizar la tarea.',

                'horas_reales.numeric' =>
                    'Ingresa una cantidad válida de horas.',

                'horas_reales.min' =>
                    'Las horas reales no pueden ser negativas.',

                'horas_reales.max' =>
                    'La cantidad de horas es demasiado grande.',

                'horas_reales.decimal' =>
                    'Utiliza máximo dos decimales.',
            ]);

            if ($esEncargado) {

                $datos = $this->validarTarea(
                    $request,
                    $proyecto
                );

                $tarea->fill($datos);
            }

            $tarea->status = $avance['status'];

            if (array_key_exists('horas_reales', $avance)) {

                $tarea->horas_reales = $avance['horas_reales'];
            }


            if ($tarea->status === 'finalizado') {

                if ($estadoAnterior !== 'finalizado') {

                    $tarea->fecha_finalizacion = now();
                }

            } else {

                $tarea->fecha_finalizacion = null;
            }

            $cambiosGenerales = $tarea->isDirty([
                'nombre',
                'descripcion',
                'horas_estimadas',
                'fecha_inicio',
                'fecha_limite',
            ]);

            $tarea->save();

            if ($cambiosGenerales) {

                Historial::registrar(
                    $proyecto->id,
                    'Modificación de tarea',
                    "Se actualizó la información de la tarea '{$tarea->nombre}'."
                );
            }

            if ($estadoAnterior !== $tarea->status) {

                $nombresEstados = [
                    'agendado' => 'Agendado',
                    'en_proceso' => 'En proceso',
                    'en_revision' => 'En revisión',
                    'finalizado' => 'Finalizado',
                ];

                $anterior = $nombresEstados[$estadoAnterior];
                $nuevo = $nombresEstados[$tarea->status];

                Historial::registrar(
                    $proyecto->id,
                    'Cambio de estado de tarea',
                    "La tarea '{$tarea->nombre}' cambió de '{$anterior}' a '{$nuevo}'."
                );
            }

            if ($encargadoAnterior != $tarea->encargado_id) {

                $nombre = $tarea->encargado?->name
                    ?? 'Sin asignar';

                Historial::registrar(
                    $proyecto->id,
                    'Cambio de encargado',
                    "La tarea '{$tarea->nombre}' ahora tiene como encargado a: {$nombre}."
                );
            }

            if ($tarea->wasChanged('horas_reales')) {

                $anteriores = $horasAnteriores ?? 'Sin registrar';

                $actuales = $tarea->horas_reales ?? 'Sin registrar';

                Historial::registrar(
                    $proyecto->id,
                    'Registro de horas reales',
                    "Las horas reales de '{$tarea->nombre}' cambiaron de {$anteriores} a {$actuales}."
                );
            }
        });

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Tarea actualizada correctamente.');
    }

    public function destroy(Proyecto $proyecto, Tarea $tarea)
    {
        $this->verificarTarea($proyecto, $tarea);

        DB::transaction(function () use ($proyecto, $tarea) {

            $proyecto = Proyecto::lockForUpdate()
                ->findOrFail($proyecto->id);

            abort_unless(
                $proyecto->esEncargado(Auth::user()),
                403
            );

            abort_if($proyecto->status === 'finalizado', 403);

            $tarea = $proyecto->tareas()
                ->lockForUpdate()
                ->findOrFail($tarea->id);

            $nombre = $tarea->nombre;

            $tarea->delete();

            Historial::registrar(
                $proyecto->id,
                'Eliminación de tarea',
                "Se eliminó la tarea '{$nombre}'."
            );
        });

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Tarea eliminada correctamente.');
    }

    public function autoasignar(Proyecto $proyecto, Tarea $tarea)
    {
        $this->verificarTarea($proyecto, $tarea);

        DB::transaction(function () use ($proyecto, $tarea) {

            $proyecto = Proyecto::lockForUpdate()
                ->findOrFail($proyecto->id);

            abort_unless(
                $proyecto->tieneAcceso(Auth::user()),
                403
            );

            abort_if($proyecto->status === 'finalizado', 403);

            $tarea = $proyecto->tareas()
                ->lockForUpdate()
                ->findOrFail($tarea->id);

            abort_if(
                $tarea->encargado_id !== null
                || $tarea->status === 'finalizado',
                403
            );

            $tarea->update([
                'encargado_id' => Auth::id(),
            ]);

            Historial::registrar(
                $proyecto->id,
                'Autoasignación de tarea',
                Auth::user()->name
                    . " se asignó la tarea '{$tarea->nombre}'."
            );
        });

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Te has asignado la tarea correctamente.');
    }

    private function verificarTarea(
        Proyecto $proyecto,
        Tarea $tarea
    ): void {

        abort_unless(
            (int) $tarea->proyecto_id === (int) $proyecto->id,
            404
        );

        abort_unless(
            $proyecto->tieneAcceso(Auth::user()),
            403
        );
    }

    private function validarTarea(
        Request $request,
        Proyecto $proyecto
    ): array {

        $inicioProyecto = $proyecto->fecha_inicio->format('Y-m-d');

        $limiteProyecto = $proyecto->fecha_limite->format('Y-m-d');

        return $request->validate([

            'nombre' => 'required|string|max:255',

            'descripcion' => 'required|string|max:2000',

            'encargado_id' => [
                'nullable',
                'integer',
                'exists:users,id',

                function ($attribute, $value, $fail) use ($proyecto) {

                    $esEncargado =
                        (int) $value === (int) $proyecto->encargado_id;

                    $esColaborador = $proyecto->colaboradores()
                        ->where('users.id', $value)
                        ->exists();

                    if (!$esEncargado && !$esColaborador) {

                        $fail('El usuario no pertenece al proyecto.');
                    }
                },
            ],

            'horas_estimadas' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999.99',
                'decimal:0,2',
            ],

            // VALIDACIÓN DE FECHAS DEL PROYECTO Y TAREA.

            'fecha_inicio' => [
                'required',
                'date',
                'after_or_equal:' . $inicioProyecto,
                'before_or_equal:' . $limiteProyecto,
            ],

            'fecha_limite' => [
                'required',
                'date',
                'after_or_equal:fecha_inicio',
                'before_or_equal:' . $limiteProyecto,
            ],

        ], [

            'required' => 'Este campo es obligatorio.',

'nombre.required' => 'El nombre de la tarea es obligatorio.',

'nombre.string' => 'Ingresa un nombre válido.',

'descripcion.required' => 'La descripción de la tarea es obligatoria.',

'descripcion.string' => 'Ingresa una descripción válida.',

'horas_estimadas.required' => 'Debes ingresar las horas estimadas.',

'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',

'fecha_limite.required' => 'La fecha límite es obligatoria.',

            'nombre.max' =>
                'El nombre no debe exceder 255 caracteres.',

            'descripcion.max' =>
                'La descripción no debe exceder 2000 caracteres.',

            'encargado_id.exists' =>
                'El usuario seleccionado no existe.',

            'horas_estimadas.numeric' =>
                'Ingresa una cantidad válida de horas.',

            'horas_estimadas.min' =>
                'Las horas deben ser mayores a cero.',

            'horas_estimadas.max' =>
                'La cantidad de horas es demasiado grande.',

            'horas_estimadas.decimal' =>
                'Utiliza máximo dos decimales.',

            'date' =>
                'Ingresa una fecha válida.',

            'fecha_inicio.after_or_equal' =>
                'La tarea no puede comenzar antes del inicio del proyecto.',

            'fecha_inicio.before_or_equal' =>
                'La tarea no puede comenzar después de la fecha límite del proyecto.',

            'fecha_limite.after_or_equal' =>
                'La fecha límite no puede ser anterior a la fecha de inicio.',

            'fecha_limite.before_or_equal' =>
                'La fecha límite de la tarea no puede superar la fecha límite del proyecto.',
        ]);
    }
}