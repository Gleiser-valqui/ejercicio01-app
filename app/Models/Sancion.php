<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    protected function casts(): array
    {
        return [
            'es_multa' => 'boolean',
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function prestamo(): BelongsTo
    {
        return $this->belongsTo(Prestamo::class);
    }
}
