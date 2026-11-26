<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class LibroAutor extends Pivot
{
    protected $table = 'libro_autor';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $fillable = [
        'libro_id',
        'autor_id',
    ];
}
