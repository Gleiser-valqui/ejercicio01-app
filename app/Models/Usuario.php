<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'usuario_id');
    }

    public function sanciones()
    {
        return $this->hasMany(Sancion::class, 'usuario_id');
    }
}
