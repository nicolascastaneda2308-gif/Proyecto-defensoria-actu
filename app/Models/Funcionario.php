<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Funcionario extends Authenticatable
{
    use Notifiable;

    protected $table = 'Funcionario';
    protected $primaryKey = 'idFuncionario';

    protected $fillable = [
        'idArea',
        'Nombres',
        'Apellidos',
        'Identificacion',
        'Telefono',
        'Cargo',
        'Especialidad',
        'Correo',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function esAdministrador(): bool
    {
        return in_array(mb_strtolower(trim($this->Cargo)), ['administrador', 'administradora'], true);
    }

    public function esAbogado(): bool
    {
        return in_array(mb_strtolower(trim($this->Cargo)), ['abogado', 'abogada'], true);
    }

    public function scopeAbogados($consulta)
    {
        return $consulta->whereRaw("LOWER(TRIM(Cargo)) IN ('abogado', 'abogada')");
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'idArea', 'idArea');
    }

    public function username()
    {
        return 'Correo';
    }
}
