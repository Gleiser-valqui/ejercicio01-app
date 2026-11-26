<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Devolucion extends Model
{
    protected $table = 'devoluciones';

    protected $fillable = [
        'prestamo_id',
        'fecha_devolucion',
        'estado_libro',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_devolucion' => 'date',
        ];
    }

    public function prestamo(): BelongsTo
    {
        return $this->belongsTo(Prestamo::class);
    }
}
