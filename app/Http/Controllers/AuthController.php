<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function registro()
    {
        return view('auth.registro');
    }

    public function registrar(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'username' => 'required|alpha_dash:ascii|max:50|unique:users,username',
            'telefono' => 'required|digits:10',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'required' => 'Este campo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'username.unique' => 'Este usuario ya existe.',
            'username.alpha_dash' => 'El usuario contiene caracteres no permitidos.',
            'telefono.digits' => 'El teléfono debe tener 10 dígitos.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario = new User();

        $usuario->name = $request->name;
        $usuario->apellido = $request->apellido;
        $usuario->email = $request->email;
        $usuario->username = $request->username;
        $usuario->telefono = $request->telefono;
        $usuario->password = Hash::make($request->password);

        $usuario->save();

        return redirect()->route('login')
            ->with('success', 'Cuenta creada correctamente. Inicia sesión.');
    }

    public function autenticar(Request $request)
    {
        $request->validate([
            'identificador' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'identificador.required' => 'Ingresa tu correo electrónico o nombre de usuario.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $campo = filter_var(
            $request->identificador,
            FILTER_VALIDATE_EMAIL
        ) ? 'email' : 'username';

        $credenciales = [
            $campo => $request->identificador,
            'password' => $request->password,
        ];

        if (Auth::attempt($credenciales, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'identificador' => 'El usuario o la contraseña son incorrectos.',
        ])->withInput(
            $request->only('identificador')
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}