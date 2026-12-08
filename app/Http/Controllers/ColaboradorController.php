<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\User;
use App\Models\Historial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ColaboradorController extends Controller
{
    public function store(Request $request, Proyecto $proyecto)
    {
        abort_unless(
            $proyecto->esEncargado(Auth::user()),
            403
        );

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ], [
            'user_id.required' => 'Selecciona un colaborador.',
            'user_id.integer' => 'El usuario seleccionado no es válido.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
        ]);

        $usuario = User::findOrFail($request->user_id);

        if ($proyecto->esEncargado($usuario)) {
            return back()->withErrors([
                'user_id' => 'El encargado no puede agregarse como colaborador.',
            ]);
        }

        DB::transaction(function () use ($proyecto, $usuario) {

            $cambios = $proyecto->colaboradores()
                ->syncWithoutDetaching([$usuario->id]);

            if (empty($cambios['attached'])) {
                throw ValidationException::withMessages([
                    'user_id' => 'Este usuario ya es colaborador del proyecto.',
                ]);
            }

            Historial::registrar(
                $proyecto->id,
                'Colaborador agregado',
                "Se agregó a {$usuario->name} {$usuario->apellido} como colaborador."
            );
        });

        return back()->with(
            'success',
            'Colaborador agregado correctamente.'
        );
    }

    public function destroy(Proyecto $proyecto, User $usuario)
    {
        abort_unless(
            $proyecto->esEncargado(Auth::user()),
            403
        );

        abort_unless(
            $proyecto->colaboradores()
                ->where('users.id', $usuario->id)
                ->exists(),
            404
        );

        if ($proyecto->tareas()
            ->where('encargado_id', $usuario->id)
            ->where('status', '!=', 'finalizado')
            ->exists()) {

            return back()->withErrors([
                'colaborador' => 'El colaborador tiene tareas pendientes. Reasigna sus tareas antes de eliminarlo.',
            ]);
        }

        DB::transaction(function () use ($proyecto, $usuario) {

            $proyecto->colaboradores()
                ->detach($usuario->id);

            Historial::registrar(
                $proyecto->id,
                'Colaborador eliminado',
                "Se eliminó a {$usuario->name} {$usuario->apellido} del proyecto."
            );
        });

        return back()->with(
            'success',
            'Colaborador eliminado correctamente.'
        );
    }
}
