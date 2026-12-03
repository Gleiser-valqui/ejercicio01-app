<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function categorias(): BelongsTo
    {
        return $this->categoria();
    }

    public function autores(): BelongsToMany
    {
        return $this->belongsToMany(Autore::class, 'libro_autor', 'libro_id', 'autor_id')->withTimestamps();
    }

    public function detallesPrestamo()
    {
        return $this->hasMany(DetallePrestamo::class, 'libro_id');
    }

    public function prestamos()
    {
        return $this->belongsToMany(Prestamo::class, 'detalle_prestamo', 'libro_id', 'prestamo_id')
            ->withPivot('cantidad', 'estado')
            ->withTimestamps();
    }
}
