<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LibroAutor extends Model
{
    protected $table = 'libro_autor';

    protected $fillable = [
        'autor_id',
        'libro_id',
    ];

    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autore::class, 'autor_id');
    }

    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class, 'libro_id');
    }
}
