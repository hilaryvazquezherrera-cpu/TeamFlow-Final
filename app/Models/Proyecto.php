<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Proyecto extends Model
{
    public const ESTADOS = [
        'agendado' => 'Agendado',
        'en_proceso' => 'En proceso',
        'finalizado' => 'Finalizado',
    ];

    protected $table = 'proyectos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'status',
        'encargado_id',
        'fecha_inicio',
        'fecha_limite',
        'fecha_finalizacion',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_limite' => 'date',
        'fecha_finalizacion' => 'datetime',
    ];

    public function encargado(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'encargado_id'
        );
    }

    public function colaboradores(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'colaboradores',
            'proyecto_id',
            'user_id'
        )->withTimestamps();
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(
            Tarea::class,
            'proyecto_id'
        );
    }

    public function historial(): HasMany
    {
        return $this->hasMany(
            Historial::class,
            'proyecto_id'
        );
    }

    public function esEncargado(User $usuario): bool
    {
        return (int) $this->encargado_id === (int) $usuario->id;
    }

    public function tieneAcceso(User $usuario): bool
    {
        if ($this->esEncargado($usuario)) {
            return true;
        }

        return $this->colaboradores()
            ->where('users.id', $usuario->id)
            ->exists();
    }

    public function getStatusTextoAttribute(): string
    {
        return self::ESTADOS[$this->status] ?? $this->status;
    }

    public function getProgresoAttribute(): int
    {
        $total = $this->tareas()->count();

        if ($total === 0) {
            return 0;
        }

        $finalizadas = $this->tareas()
            ->where('status', 'finalizado')
            ->count();

        return (int) round(
            ($finalizadas / $total) * 100
        );
    }

    public function getRetrasadoAttribute(): bool
    {
        $fechaLimite = Carbon::parse(
            $this->fecha_limite
        )->startOfDay();

        return $this->status !== 'finalizado'
            && $fechaLimite->lt(Carbon::today());
    }

    public function getDiasRetrasoAttribute(): int
    {
        if (!$this->getRetrasadoAttribute()) {
            return 0;
        }

        $fechaLimite = Carbon::parse(
            $this->fecha_limite
        )->startOfDay();

        return (int) $fechaLimite->diffInDays(
            Carbon::today(),
            true
        );
    }

    public function getProximoVencerAttribute(): bool
    {
        $fechaLimite = Carbon::parse(
            $this->fecha_limite
        )->startOfDay();

        return $this->status !== 'finalizado'
            && !$this->getRetrasadoAttribute()
            && $fechaLimite->lte(
                Carbon::today()->addDays(3)
            );
    }
}