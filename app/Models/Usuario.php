<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'tipo',
        'email',
        'telefono',
        'grado_seccion',
        'foto_url',
        'estado',
    ];

    public function getNombreCompletoAttribute(): string
    {
        return $this->nombres.' '.$this->apellidos;
    }

    public function prestamos(): HasMany
    {
        return $this->hasMany(Prestamo::class);
    }

    public function sanciones(): HasMany
    {
        return $this->hasMany(Sancion::class);
    }
}
