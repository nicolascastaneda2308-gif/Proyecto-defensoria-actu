<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Funcionario;
use App\Models\Ciudad;
use App\Models\Ciudadano;
use App\Models\Pqrs;
use Database\Seeders\AreaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GestionAreasTest extends TestCase
{
    use RefreshDatabase;

    private Area $origen;
    private Funcionario $admin;
    private Funcionario $abogado;

    protected function setUp(): void
    {
        parent::setUp();
        $this->origen = Area::create(['Nombre'=>'Jurídica', 'Nivel'=>'Central', 'Descripcion'=>'Área de prueba']);
        $crear = fn ($nombre, $cargo) => Funcionario::create([
            'idArea'=>$this->origen->getKey(), 'Nombres'=>$nombre, 'Apellidos'=>'Prueba', 'Identificacion'=>$nombre,
            'Telefono'=>'3000000000', 'Cargo'=>$cargo, 'Especialidad'=>'Derecho de familia', 'Correo'=>$nombre.'@example.test', 'password'=>'password123',
        ]);
        $this->admin = $crear('admin', 'Administrador');
        $this->abogado = $crear('abogado', 'Abogado');
    }

    public function test_administrador_crea_edita_y_cambia_estado(): void
    {
        $this->actingAs($this->admin, 'funcionario');
        $this->get(route('funcionarios.areas.listado'))->assertOk()->assertSee('Jurídica');
        $datos = ['Nombre'=>'Familia', 'Nivel'=>'Regional', 'Descripcion'=>'Orientación familiar'];
        $this->post(route('funcionarios.areas.guardar'), $datos)->assertSessionHasNoErrors()->assertRedirect();
        $area = Area::where('Nombre', 'Familia')->firstOrFail();
        $this->assertTrue($area->Activa);
        $this->get(route('funcionarios.areas.detalle', $area))->assertOk()->assertSee('Familia');
        $this->post(route('funcionarios.areas.guardar'), $datos)->assertSessionHasErrors('Nombre');
        $this->put(route('funcionarios.areas.actualizar', $area), array_replace($datos, ['Nombre'=>'Familia regional']))->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Familia regional', $area->fresh()->Nombre);
        $this->patch(route('funcionarios.areas.estado', $area), ['Activa'=>0])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertFalse($area->fresh()->Activa);
        $this->patch(route('funcionarios.areas.estado', $area), ['Activa'=>1])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertTrue($area->fresh()->Activa);
        $this->patch(route('funcionarios.areas.estado', $this->origen), ['Activa'=>0])->assertSessionHasErrors('Activa');
    }

    public function test_traslado_conserva_caso_y_restringe_destinos(): void
    {
        $destino = Area::create(['Nombre'=>'Destino','Nivel'=>'Central','Descripcion'=>'Área destino','Activa'=>true]);
        $inactiva = Area::create(['Nombre'=>'Inactiva','Nivel'=>'Central','Descripcion'=>'Área inactiva','Activa'=>false]);
        $ciudad = Ciudad::create(['Municipio'=>'Tunja']);
        $ciudadano = Ciudadano::create(['idCiudad'=>$ciudad->getKey(),'TipoDocumento'=>'CC','NumeroDocumento'=>'123','Nombres'=>'Ana','Apellidos'=>'Prueba','Correo'=>'ana@example.test','Telefono'=>'3000000000','Direccion'=>'Calle 1','SexoIdentificado'=>'F','password'=>'password123']);
        $caso = Pqrs::create(['idCiudadano'=>$ciudadano->getKey(),'idFuncionario'=>$this->abogado->getKey(),'Radicado'=>'AREA-1','Tipo'=>'Queja','Asunto'=>'Prueba','Descripcion'=>'Descripción del caso','Estado'=>'En tramite','EstadoAsignacion'=>'Aceptada']);
        $this->actingAs($this->admin, 'funcionario');
        $this->patch(route('funcionarios.abogados.area', $this->abogado), ['idArea'=>$inactiva->getKey()])->assertSessionHasErrors('idArea');
        $this->patch(route('funcionarios.abogados.area', $this->admin), ['idArea'=>$destino->getKey()])->assertForbidden();
        $this->patch(route('funcionarios.abogados.area', $this->abogado), ['idArea'=>$destino->getKey()])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertEquals($destino->getKey(), $this->abogado->fresh()->idArea);
        $this->assertEquals($this->abogado->getKey(), $caso->fresh()->idFuncionario);
        $this->assertSame(1, $destino->casos()->count());
        $this->assertSame(0, $this->origen->casos()->count());
        $this->get(route('funcionarios.abogados.listado'))->assertOk()->assertDontSee('Inactiva');
        $this->post(route('funcionarios.abogados.guardar'), ['idArea'=>$inactiva->getKey(),'Nombres'=>'Nuevo','Apellidos'=>'Abogado','Identificacion'=>'12345','Telefono'=>'3000000001','Correo'=>'nuevo@example.test','Especialidad'=>'Derecho laboral','password'=>'password1234','password_confirmation'=>'password1234'])->assertSessionHasErrors('idArea');
    }

    public function test_abogado_no_puede_administrar_areas(): void
    {
        $this->actingAs($this->abogado, 'funcionario');
        $this->get(route('funcionarios.areas.listado'))->assertForbidden();
        $this->get(route('funcionarios.areas.detalle', $this->origen))->assertForbidden();
        $this->post(route('funcionarios.areas.guardar'), [])->assertForbidden();
        $this->put(route('funcionarios.areas.actualizar', $this->origen), [])->assertForbidden();
        $this->patch(route('funcionarios.areas.estado', $this->origen), ['Activa'=>0])->assertForbidden();
        $this->patch(route('funcionarios.abogados.area', $this->abogado), [])->assertForbidden();
    }

    public function test_seeder_no_duplica_ni_reactiva_areas(): void
    {
        $this->seed(AreaSeeder::class);
        $area = Area::where('Nombre', 'Derechos Humanos')->firstOrFail();
        $area->update(['Activa'=>false, 'Descripcion'=>'Descripción personalizada']);
        $cantidad = Area::count();
        $this->seed(AreaSeeder::class);
        $this->assertSame($cantidad, Area::count());
        $this->assertFalse($area->fresh()->Activa);
        $this->assertSame('Descripción personalizada', $area->fresh()->Descripcion);
    }
}
