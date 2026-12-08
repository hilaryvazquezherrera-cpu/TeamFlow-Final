<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = [
        'proyecto_id',
        'nombre',
        'descripcion',
        'encargado_id',
        'status',
        'horas_estimadas',
        'horas_reales',
        'fecha_inicio',
        'fecha_limite',
        'fecha_finalizacion',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_limite' => 'date',
        'fecha_finalizacion' => 'datetime',
        'horas_estimadas' => 'decimal:2',
        'horas_reales' => 'decimal:2',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(
            Proyecto::class,
            'proyecto_id'
        );
    }

    public function encargado(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'encargado_id'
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

    public function getDiferenciaHorasAttribute(): ?float
    {
        if ($this->horas_reales === null) {
            return null;
        }

        return round(
            (float) $this->horas_reales
            - (float) $this->horas_estimadas,
            2
        );
    }
}