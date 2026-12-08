<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ColaboradorController;
use App\Http\Controllers\TareaController;

/*
|--------------------------------------------------------------------------
| Ruta principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Login y registro
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'autenticar'])
        ->name('login.autenticar');

    Route::get('/registro', [AuthController::class, 'registro'])
        ->name('registro');

    Route::post('/registro', [AuthController::class, 'registrar'])
        ->name('registro.guardar');

});

/*
|--------------------------------------------------------------------------
| Rutas protegidas
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard y cierre de sesión
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | CRUD de usuarios
    |--------------------------------------------------------------------------
    */

    Route::resource('usuarios', UsuarioController::class)
        ->only(['index', 'edit', 'update', 'destroy'])
        ->parameters(['usuarios' => 'usuario']);

    /*
    |--------------------------------------------------------------------------
    | CRUD de proyectos
    |--------------------------------------------------------------------------
    */

    Route::resource('proyectos', ProyectoController::class)
        ->parameters(['proyectos' => 'proyecto']);

    /*
    |--------------------------------------------------------------------------
    | Gestión de colaboradores
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/proyectos/{proyecto}/colaboradores',
        [ColaboradorController::class, 'store']
    )->name('colaboradores.store');

    Route::delete(
        '/proyectos/{proyecto}/colaboradores/{usuario}',
        [ColaboradorController::class, 'destroy']
    )->name('colaboradores.destroy');

    /*
    |--------------------------------------------------------------------------
    | CRUD de tareas
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/proyectos/{proyecto}/tareas/crear',
        [TareaController::class, 'create']
    )->name('tareas.create');

    Route::post(
        '/proyectos/{proyecto}/tareas',
        [TareaController::class, 'store']
    )->name('tareas.store');

    Route::get(
        '/proyectos/{proyecto}/tareas/{tarea}/editar',
        [TareaController::class, 'edit']
    )->name('tareas.edit');

    Route::put(
        '/proyectos/{proyecto}/tareas/{tarea}',
        [TareaController::class, 'update']
    )->name('tareas.update');

    Route::delete(
        '/proyectos/{proyecto}/tareas/{tarea}',
        [TareaController::class, 'destroy']
    )->name('tareas.destroy');

    /*
    |--------------------------------------------------------------------------
    | Autoasignación de tareas
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/proyectos/{proyecto}/tareas/{tarea}/autoasignar',
        [TareaController::class, 'autoasignar']
    )->name('tareas.autoasignar');

});
