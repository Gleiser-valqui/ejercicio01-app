<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Autor extends Model
{
    protected $table = 'autores';

    protected $fillable = [
        'nombre',
        'apellido',
        'nacionalidad',
        'biografia',
    ];

    public function getNombreCompletoAttribute(): string
    {
        return $this->nombre.' '.$this->apellido;
    }

    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class, 'libro_autor', 'autor_id', 'libro_id')
            ->withTimestamps();
    }
}
