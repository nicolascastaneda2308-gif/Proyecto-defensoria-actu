<?php

namespace Tests\Feature;

use App\Models\Ciudad;
use App\Models\Ciudadano;
use App\Models\Area;
use App\Models\Funcionario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DefensoriaDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_login_pages_are_available(): void
    {
        $this->get('/')->assertOk();
        $this->get('/ciudadanos/iniciar-sesion')->assertOk();
        $this->get('/ciudadanos/registro')->assertOk();
        $this->get('/funcionarios/iniciar-sesion')->assertOk();
    }

    public function test_citizen_can_register_and_access_profile(): void
    {
        $ciudad = Ciudad::create(['Municipio' => 'Bogotá']);

        $response = $this->post('/ciudadanos/registro', [
            'ciudad_id' => $ciudad->idCiudad,
            'tipo_documento' => 'CC',
            'numero_documento' => '123456789',
            'nombres' => 'Ana',
            'apellidos' => 'Prueba',
            'correo' => 'ana@example.test',
            'telefono' => '3000000000',
            'direccion' => 'Carrera 1 # 2-3',
            'sexo' => 'F',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/ciudadanos/perfil');
        $this->assertAuthenticatedAs(Ciudadano::where('Correo', 'ana@example.test')->first(), 'ciudadano');
    }

    public function test_citizen_can_create_pqrs_and_see_it(): void
    {
        $ciudad = Ciudad::create(['Municipio' => 'Bogotá']);
        $ciudadano = Ciudadano::create([
            'idCiudad' => $ciudad->idCiudad, 'TipoDocumento' => 'CC', 'NumeroDocumento' => '999',
            'Nombres' => 'Carlos', 'Apellidos' => 'Demo', 'Correo' => 'carlos@example.test',
            'Telefono' => '3000000000', 'Direccion' => 'Calle 1', 'SexoIdentificado' => 'M',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($ciudadano, 'ciudadano')->post('/ciudadanos/pqrs', [
            'tipo' => 'Peticion', 'asunto' => 'Solicitud de información',
            'descripcion' => 'Necesito información sobre el trámite de una petición.',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('PQRS', ['idCiudadano' => $ciudadano->idCiudadano, 'Estado' => 'Recibida']);
    }

    public function test_functionary_can_access_dashboard(): void
    {
        $area = Area::create(['Nombre' => 'Demo', 'Nivel' => 'Central', 'Descripcion' => 'Área de demostración']);
        $funcionario = Funcionario::create([
            'idArea' => $area->idArea, 'Nombres' => 'Admin', 'Apellidos' => 'Demo', 'Identificacion' => '1',
            'Telefono' => '3000000000', 'Cargo' => 'Administrador', 'Correo' => 'admin@example.test',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($funcionario, 'funcionario')
            ->get('/funcionarios/panel')
            ->assertOk();
    }
}
