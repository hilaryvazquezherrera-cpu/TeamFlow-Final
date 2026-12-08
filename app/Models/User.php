<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'apellido',
        'email',
        'username',
        'telefono',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function proyectos(): HasMany
    {
        return $this->hasMany(
            Proyecto::class,
            'encargado_id'
        );
    }

    public function colaboraciones(): BelongsToMany
    {
        return $this->belongsToMany(
            Proyecto::class,
            'colaboradores',
            'user_id',
            'proyecto_id'
        )->withTimestamps();
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(
            Tarea::class,
            'encargado_id'
        );
    }

    public function historial(): HasMany
    {
        return $this->hasMany(
            Historial::class,
            'user_id'
        );
    }
}