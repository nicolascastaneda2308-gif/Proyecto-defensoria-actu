<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\CalendarioColombiano;
use App\Services\PlazoPeticion;

class Pqrs extends Model
{
    protected $table = 'PQRS';
    protected $primaryKey = 'idPQRS';
    public $timestamps = false;

    protected $fillable = [
        'idCiudadano', 'idFuncionario', 'Radicado', 'Tipo', 'Asunto',
        'Descripcion', 'Categoria', 'Prioridad', 'EstadoAsignacion', 'Estado', 'Respuesta', 'FechaRadicacion', 'FechaActualizacion', 'ModalidadPlazo', 'FechaVencimiento', 'PlazoConfirmado',
    ];

    protected function casts(): array
    {
        return [
            'FechaRadicacion' => 'datetime',
            'FechaActualizacion' => 'datetime',
            'FechaVencimiento' => 'date',
            'PlazoConfirmado' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Pqrs $caso) {
            // Guardamos la hora local de radicación, sin cambiar el huso global de Laravel.
            $caso->FechaRadicacion ??= now('America/Bogota')->format('Y-m-d H:i:s');
            $caso->ModalidadPlazo ??= 'General';
            $caso->PlazoConfirmado ??= false;
            $caso->FechaVencimiento ??= PlazoPeticion::vencimiento($caso->FechaRadicacion->format('Y-m-d'), $caso->ModalidadPlazo);
        });
    }

    public function indicadorPlazo(): array
    {
        return PlazoPeticion::indicador($this->FechaVencimiento?->format('Y-m-d'), $this->Estado);
    }

    public function scopePorVencimiento($consulta, string $filtro)
    {
        $hoy = CalendarioColombiano::hoy();
        $fecha = $hoy->format('Y-m-d');
        $limite = CalendarioColombiano::sumar($hoy, 3)->format('Y-m-d');
        if ($filtro === 'finalizada') return $consulta->whereIn('Estado', ['Respondida','Cerrada']);
        $consulta->whereNotIn('Estado', ['Respondida','Cerrada']);
        return match ($filtro) {
            'vencida' => $consulta->whereDate('FechaVencimiento','<',$fecha),
            'hoy' => $consulta->whereDate('FechaVencimiento',$fecha),
            'proxima' => $consulta->whereDate('FechaVencimiento','>',$fecha)->whereDate('FechaVencimiento','<=',$limite),
            'vigente' => $consulta->whereDate('FechaVencimiento','>',$limite),
            'sin_fecha' => $consulta->whereNull('FechaVencimiento'),
            'por_confirmar' => $consulta->where('PlazoConfirmado',false),
            'urgente' => $consulta->where('Prioridad','Urgente'),
            default => $consulta,
        };
    }

    public function scopeVisiblesPara($consulta, Funcionario $funcionario)
    {
        return $funcionario->esAdministrador() ? $consulta : $consulta->where('idFuncionario', $funcionario->idFuncionario);
    }

    public function visiblePara(Funcionario $funcionario): bool
    {
        return $funcionario->esAdministrador() || ($this->idFuncionario !== null && (int) $this->idFuncionario === (int) $funcionario->idFuncionario);
    }

    public function historial()
    {
        return $this->hasMany(HistorialCaso::class, 'idPQRS')->orderByDesc('idHistorial');
    }

    public function estadoPublico(): string
    {
        if (in_array($this->Estado, ['Respondida', 'Cerrada'], true)) return $this->Estado;
        if ($this->EstadoAsignacion === 'Pendiente') return 'Asignada - pendiente de aceptación';
        if ($this->EstadoAsignacion === 'Aceptada') return 'En trámite';
        return $this->Estado;
    }

    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'idCiudadano', 'idCiudadano');
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'idFuncionario', 'idFuncionario');
    }

    public function adjuntos()
    {
        return $this->hasMany(AdjuntoPqrs::class, 'idPQRS', 'idPQRS')->latest('FechaSubida');
    }
}
