<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('name')->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function edit(User $usuario)
    {
        abort_unless(Auth::id() === $usuario->id, 403);

        return view('usuarios.editar', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        abort_unless(Auth::id() === $usuario->id, 403);

        $request->validate([
            'name' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuario->id)
            ],
            'username' => [
                'required',
                'alpha_dash:ascii',
                'max:50',
                Rule::unique('users', 'username')->ignore($usuario->id)
            ],
            'telefono' => 'required|digits:10',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'required' => 'Este campo es obligatorio.',
            'max' => 'El campo no debe exceder el límite permitido.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'username.unique' => 'Este usuario ya existe.',
            'username.alpha_dash' => 'El usuario contiene caracteres no permitidos.',
            'telefono.digits' => 'El teléfono debe tener 10 dígitos.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario->name = $request->name;
        $usuario->apellido = $request->apellido;
        $usuario->email = $request->email;
        $usuario->username = $request->username;
        $usuario->telefono = $request->telefono;

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, User $usuario)
    {
        abort_unless(Auth::id() === $usuario->id, 403);

        $request->validate([
            'password' => 'required|current_password',
        ], [
            'password.required' => 'Ingresa tu contraseña actual para eliminar la cuenta.',
            'password.current_password' => 'La contraseña actual es incorrecta.',
        ]);

        if (
            $usuario->proyectos()->exists() ||
            $usuario->colaboraciones()->exists() ||
            $usuario->tareas()->exists() ||
            $usuario->historial()->exists()
        ) {
            return back()->withErrors([
                'usuario' => 'No puedes eliminar una cuenta vinculada a proyectos o actividades.'
            ]);
        }

        $usuario->delete();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Cuenta eliminada correctamente.');
    }
}