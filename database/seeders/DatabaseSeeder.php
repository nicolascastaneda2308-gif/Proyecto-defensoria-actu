<?php

namespace Database\Seeders;

use App\Models\Ciudad;
use App\Models\Ciudadano;
use App\Models\Pqrs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CiudadSeeder::class,
            AreaSeeder::class,
            FuncionarioSeeder::class,
        ]);

        $ciudad = Ciudad::where('Municipio', 'Bogotá')->first();

        $ciudadano = Ciudadano::firstOrCreate(
            ['Correo' => 'ciudadano@defensoria.test'],
            [
                'idCiudad' => $ciudad->idCiudad,
                'TipoDocumento' => 'CC',
                'NumeroDocumento' => '1000000001',
                'Nombres' => 'Carlos',
                'Apellidos' => 'Ciudadano',
                'Telefono' => '3001234567',
                'Direccion' => 'Carrera 10 # 20-30',
                'SexoIdentificado' => 'M',
                'password' => Hash::make('password123'),
            ]
        );

        Pqrs::firstOrCreate(
            ['Radicado' => 'DEF-DEMO-0001'],
            [
                'idCiudadano' => $ciudadano->idCiudadano,
                'idFuncionario' => null,
                'EstadoAsignacion' => 'Sin asignar',
                'Tipo' => 'Peticion',
                'Asunto' => 'Solicitud de orientación',
                'Descripcion' => 'Solicitud de información sobre el procedimiento para presentar una petición ante la Defensoría.',
                'Estado' => 'Recibida',
                'Respuesta' => null,
            ]
        );
    }
}
