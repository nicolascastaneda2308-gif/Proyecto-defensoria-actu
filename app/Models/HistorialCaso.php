<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HistorialCaso extends Model
{
    protected $table = 'HistorialCaso';
    protected $primaryKey = 'idHistorial';
    public $timestamps = false;
    protected $fillable = ['idPQRS', 'idActor', 'idOrigen', 'idDestino', 'Accion', 'Motivo', 'Fecha'];
    protected function casts(): array { return ['Fecha' => 'datetime']; }
    public function actor() { return $this->belongsTo(Funcionario::class, 'idActor'); }
    public function origen() { return $this->belongsTo(Funcionario::class, 'idOrigen'); }
    public function destino() { return $this->belongsTo(Funcionario::class, 'idDestino'); }
}
