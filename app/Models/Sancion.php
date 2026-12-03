<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sancion extends Model
{
    protected $table = 'sanciones';

    protected $fillable = [
        'usuario_id',
        'prestamo_id',
        'tipo',
        'es_multa',
        'monto',
        'dias_suspension',
        'fecha_inicio',
        'fecha_fin',
        'motivo',
        'estado',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }
}
