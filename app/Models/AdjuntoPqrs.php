<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdjuntoPqrs extends Model
{
    protected $table = 'PQRS_Adjunto';
    protected $primaryKey = 'idAdjunto';
    public $timestamps = false;

    protected $fillable = [
        'idPQRS',
        'nombreOriginal',
        'nombreArchivo',
        'ruta',
        'tipoMime',
        'tamano',
        'FechaSubida',
    ];

    protected function casts(): array
    {
        return [
            'FechaSubida' => 'datetime',
            'tamano' => 'integer',
        ];
    }

    public function pqrs()
    {
        return $this->belongsTo(Pqrs::class, 'idPQRS', 'idPQRS');
    }

    public function getTamanoLegibleAttribute(): string
    {
        $bytes = $this->tamano ?? 0;
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1024 * 1024) return number_format($bytes / 1024, 1) . ' KB';
        return number_format($bytes / (1024 * 1024), 1) . ' MB';
    }
}
