<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'Area';
    protected $primaryKey = 'idArea';
    public $timestamps = false;

    protected $fillable = ['Nombre', 'Nivel', 'Descripcion', 'Activa'];

    protected function casts(): array
    {
        return ['Activa' => 'boolean'];
    }

    public function scopeActivas($consulta)
    {
        return $consulta->where('Activa', true);
    }

    public function casos()
    {
        return $this->hasManyThrough(Pqrs::class, Funcionario::class, 'idArea', 'idFuncionario', 'idArea', 'idFuncionario');
    }

    public function funcionarios()
    {
        return $this->hasMany(Funcionario::class, 'idArea', 'idArea');
    }
}
