<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Historial extends Model
{
    protected $table = 'historial';

    protected $fillable = [
        'proyecto_id',
        'user_id',
        'nombre_usuario',
        'accion',
        'descripcion',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(
            Proyecto::class,
            'proyecto_id'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public static function registrar(
        int $proyectoId,
        string $accion,
        string $descripcion
    ): self {
        $usuario = Auth::user();

        if (!$usuario instanceof User) {
            abort(401, 'Usuario no autenticado.');
        }

        $historial = new self();

        $historial->proyecto_id = $proyectoId;
        $historial->user_id = $usuario->id;
        $historial->nombre_usuario =
            $usuario->name . ' ' . $usuario->apellido;

        $historial->accion = $accion;
        $historial->descripcion = $descripcion;

        $historial->save();

        return $historial;
    }
}