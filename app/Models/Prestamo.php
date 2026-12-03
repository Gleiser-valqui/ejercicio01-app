<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    protected $fillable = [
        'usuario_id',
        'fecha_prestamo',
        'fecha_vencimiento',
        'estado',
        'observaciones',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetallePrestamo::class, 'prestamo_id');
    }

    public function libros()
    {
        return $this->belongsToMany(Libro::class, 'detalle_prestamo', 'prestamo_id', 'libro_id')
            ->withPivot('cantidad', 'estado')
            ->withTimestamps();
    }

    public function devolucion()
    {
        return $this->hasOne(Devolucion::class, 'prestamo_id');
    }

    public function sanciones()
    {
        return $this->hasMany(Sancion::class, 'prestamo_id');
    }
}
