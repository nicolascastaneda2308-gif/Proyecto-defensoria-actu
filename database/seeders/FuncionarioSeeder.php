<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Funcionario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FuncionarioSeeder extends Seeder
{
    public function run(): void
    {
        $area = Area::firstOrCreate(
            ['Nombre' => 'Atención al Ciudadano'],
            ['Nivel' => 'Central', 'Descripcion' => 'Área encargada de la gestión de peticiones ciudadanas']
        );

        Funcionario::firstOrCreate(['Correo' => 'luispulido@defensoria.test'], [
            'idArea' => $area->idArea,
            'Nombres' => 'Luis Antonio',
            'Apellidos' => 'Pulido Fresno',
            'Identificacion' => '0000000000',
            'Telefono' => '3000000000',
            'Cargo' => 'Administrador',
            'password' => Hash::make('contrasena123'),
        ]);
    }
}
