<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'cod_sbn',
        'editorial',
        'anio_publicacion',
        'categoria_id',
        'cantidad_total',
        'cantidad_disponible',
        'descripcion',
        'estado',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function autores(): BelongsToMany
    {
        return $this->belongsToMany(Autor::class, 'libro_autor', 'libro_id', 'autor_id')
            ->withTimestamps();
    }

    public function detallePrestamos(): HasMany
    {
        return $this->hasMany(DetallePrestamo::class);
    }

    public function prestamos(): BelongsToMany
    {
        return $this->belongsToMany(Prestamo::class, 'detalle_prestamo', 'libro_id', 'prestamo_id')
            ->withPivot('cantidad', 'estado')
            ->withTimestamps();
    }
}
