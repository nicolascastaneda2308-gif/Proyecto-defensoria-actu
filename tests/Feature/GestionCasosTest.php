<?php
namespace Tests\Feature;

use App\Models\Area;
use App\Models\Ciudad;
use App\Models\Ciudadano;
use App\Models\Funcionario;
use App\Models\Pqrs;
use App\Models\AdjuntoPqrs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GestionCasosTest extends TestCase
{
    use RefreshDatabase;
    private Funcionario $admin;
    private Funcionario $familia;
    private Funcionario $penal;
    private Ciudadano $ciudadano;

    protected function setUp(): void
    {
        parent::setUp();
        $area = Area::create(['Nombre'=>'Jurídica','Nivel'=>'Central','Descripcion'=>'Área de prueba']);
        $crear = fn ($n, $cargo, $especialidad) => Funcionario::create([
            'idArea'=>$area->getKey(), 'Nombres'=>$n, 'Apellidos'=>'Prueba', 'Identificacion'=>$n,
            'Telefono'=>'3000000000','Cargo'=>$cargo,'Especialidad'=>$especialidad,'Correo'=>$n.'@example.test','password'=>'password123',
        ]);
        $this->admin = $crear('admin','Administrador',null);
        $this->familia = $crear('familia','Abogado','Derecho de familia');
        $this->penal = $crear('penal','Abogada','Derecho penal');
        $ciudad = Ciudad::create(['Municipio'=>'Tunja']);
        $this->ciudadano = Ciudadano::create(['idCiudad'=>$ciudad->getKey(),'TipoDocumento'=>'CC','NumeroDocumento'=>'123','Nombres'=>'Ana','Apellidos'=>'Prueba','Correo'=>'ana@example.test','Telefono'=>'3000000000','Direccion'=>'Calle 1','SexoIdentificado'=>'F','password'=>'password123']);
    }

    private function radicar(): Pqrs
    {
        $this->actingAs($this->ciudadano,'ciudadano')->post(route('ciudadano.pqrs.guardar'),[
            'tipo'=>'Queja','categoria'=>'Violencia intrafamiliar','asunto'=>'Caso de prueba','descripcion'=>'Solicito orientación jurídica para este caso de prueba.',
        ])->assertSessionHasNoErrors()->assertRedirect();
        return Pqrs::firstOrFail();
    }
    private function asignar(Pqrs $caso): void
    {
        $this->actingAs($this->admin,'funcionario')->post(route('funcionarios.pqrs.asignar',$caso),[
            'categoria'=>'Violencia intrafamiliar','prioridad'=>'Urgente','idFuncionario'=>$this->familia->getKey(),
        ])->assertSessionHasNoErrors()->assertRedirect();
    }
    public function test_flujo_completo_con_remision_y_respuesta(): void
    {
        $caso = $this->radicar();
        $this->assertSame('Urgente',$caso->Prioridad);
        $this->assertSame('Sin asignar',$caso->EstadoAsignacion);
        $this->actingAs($this->admin,'funcionario')->get(route('funcionarios.pqrs.listado'))->assertOk()->assertSee($caso->Radicado);
        $this->get(route('funcionarios.pqrs.detalle',$caso))->assertOk()->assertSee('Derecho de familia');
        $this->asignar($caso);
        $this->assertSame('Pendiente',$caso->fresh()->EstadoAsignacion);
        $this->actingAs($this->familia,'funcionario')->get(route('funcionarios.panel'))->assertOk()->assertSee('Por aceptar');
        $this->get(route('funcionarios.pqrs.detalle',$caso))->assertOk()->assertSee('Aceptar caso');
        $this->put(route('funcionarios.pqrs.actualizar',$caso),['estado'=>'Respondida','respuesta'=>'Respuesta de prueba'])->assertStatus(409);
        $this->post(route('funcionarios.pqrs.aceptar',$caso))->assertRedirect();
        $this->assertSame('Aceptada',$caso->fresh()->EstadoAsignacion);
        $this->post(route('funcionarios.pqrs.remitir',$caso),['idFuncionario'=>$this->penal->getKey(),'motivo'=>'Se requiere otra especialidad.'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('funcionarios.pqrs.detalle',$caso))->assertForbidden();
        $this->get(route('funcionarios.pqrs.listado'))->assertDontSee($caso->Radicado);
        $this->actingAs($this->penal,'funcionario')->get(route('funcionarios.pqrs.detalle',$caso))->assertOk()->assertSee('Remisión');
        $this->post(route('funcionarios.pqrs.aceptar',$caso))->assertRedirect();
        $this->put(route('funcionarios.pqrs.actualizar',$caso),['estado'=>'Respondida','respuesta'=>'Respuesta de prueba'])->assertSessionHasNoErrors()->assertRedirect();
        $this->put(route('funcionarios.pqrs.actualizar',$caso),['estado'=>'Cerrada','respuesta'=>'Respuesta de prueba'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Cerrada',$caso->fresh()->Estado);
        $this->assertDatabaseCount('HistorialCaso',6);
        $this->actingAs($this->ciudadano,'ciudadano')->get(route('ciudadano.pqrs.detalle',$caso))->assertOk()->assertSee('Respuesta de prueba')->assertDontSee('Se requiere otra especialidad.');
    }
    public function test_permisos_y_descarga_privada(): void
    {
        $caso=$this->radicar();
        $this->asignar($caso);
        Storage::fake('local');
        Storage::disk('local')->put('pqrs/prueba.pdf','contenido');
        $adjunto=AdjuntoPqrs::create(['idPQRS'=>$caso->getKey(),'nombreOriginal'=>'prueba.pdf','nombreArchivo'=>'prueba.pdf','ruta'=>'pqrs/prueba.pdf','tipoMime'=>'application/pdf','tamano'=>9]);
        $this->actingAs($this->penal,'funcionario')->get(route('funcionarios.pqrs.detalle',$caso))->assertForbidden();
        $this->get(route('funcionarios.pqrs.archivo.descargar',$adjunto))->assertForbidden();
        $this->post(route('funcionarios.pqrs.aceptar',$caso))->assertForbidden();
        $this->post(route('funcionarios.pqrs.asignar',$caso),[])->assertForbidden();
        $this->get(route('funcionarios.ciudadanos.listado'))->assertForbidden();
        $this->get(route('funcionarios.abogados.listado'))->assertForbidden();
        $this->actingAs($this->familia,'funcionario')->get(route('funcionarios.pqrs.archivo.descargar',$adjunto))->assertOk();
        $this->post(route('funcionarios.pqrs.remitir',$caso),['idFuncionario'=>$this->familia->getKey(),'motivo'=>'No válido'])->assertSessionHasErrors('idFuncionario');
        $this->post(route('funcionarios.pqrs.remitir',$caso),['idFuncionario'=>$this->penal->getKey()])->assertSessionHasErrors('motivo');
        $this->assertSame($this->familia->getKey(),$caso->fresh()->idFuncionario);
    }
    public function test_clasificacion_y_registro_de_abogado(): void
    {
        $caso=$this->radicar();
        $this->actingAs($this->admin,'funcionario')->post(route('funcionarios.pqrs.clasificar',$caso),['categoria'=>'Amenazas','prioridad'=>'Alta'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Amenazas',$caso->fresh()->Categoria);
        $this->get(route('funcionarios.abogados.listado'))->assertOk();
        $this->post(route('funcionarios.abogados.guardar'),['idArea'=>$this->admin->idArea,'Nombres'=>'Nuevo','Apellidos'=>'Abogado','Identificacion'=>'12345','Telefono'=>'3000000001','Correo'=>'nuevo@example.test','Especialidad'=>'Derecho laboral','password'=>'password1234','password_confirmation'=>'password1234'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('Funcionario',['Correo'=>'nuevo@example.test','Cargo'=>'Abogado','Especialidad'=>'Derecho laboral']);
    }
    public function test_control_de_plazos_y_permisos(): void
    {
        $caso=$this->radicar();
        $original=$caso->FechaVencimiento->format('Y-m-d');
        $this->assertFalse($caso->PlazoConfirmado);
        $this->assertSame(\App\Services\PlazoPeticion::vencimiento($caso->FechaRadicacion->format('Y-m-d'),'General'),$original);
        $this->asignar($caso);
        $this->actingAs($this->familia,'funcionario')->patch(route('funcionarios.pqrs.plazo',$caso),['modalidad'=>'Informacion','motivo_plazo'=>'Revisión de modalidad'])->assertForbidden();
        $this->assertSame($original,$caso->fresh()->FechaVencimiento->format('Y-m-d'));
        $this->actingAs($this->admin,'funcionario')->patch(route('funcionarios.pqrs.plazo',$caso),['modalidad'=>'Informacion','motivo_plazo'=>'Se solicitaron documentos.'])->assertSessionHasNoErrors()->assertRedirect();
        $confirmado=$caso->fresh();
        $this->assertTrue($confirmado->PlazoConfirmado);
        $this->assertSame(\App\Services\PlazoPeticion::vencimiento($caso->FechaRadicacion->format('Y-m-d'),'Informacion'),$confirmado->FechaVencimiento->format('Y-m-d'));
        $this->actingAs($this->familia,'funcionario')->post(route('funcionarios.pqrs.remitir',$caso),['idFuncionario'=>$this->penal->getKey(),'motivo'=>'Se requiere otra especialidad.'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($confirmado->FechaVencimiento->format('Y-m-d'),$caso->fresh()->FechaVencimiento->format('Y-m-d'));
        $this->assertTrue($caso->fresh()->PlazoConfirmado);
        $caso->update(['FechaVencimiento'=>\App\Services\CalendarioColombiano::hoy()->modify('-1 day')->format('Y-m-d')]);
        $this->get(route('funcionarios.pqrs.listado',['vencimiento'=>'vencida']))->assertOk()->assertDontSee($caso->Radicado);
        $this->actingAs($this->penal,'funcionario')->get(route('funcionarios.pqrs.listado',['vencimiento'=>'vencida']))->assertOk()->assertSee($caso->Radicado);
        $this->post(route('funcionarios.pqrs.aceptar',$caso))->assertRedirect();
        $this->put(route('funcionarios.pqrs.actualizar',$caso),['estado'=>'Respondida','respuesta'=>'Respuesta de prueba'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('funcionarios.pqrs.listado',['vencimiento'=>'vencida']))->assertOk()->assertDontSee($caso->Radicado);
        $this->actingAs($this->ciudadano,'ciudadano')->get(route('ciudadano.pqrs.detalle',$caso))->assertOk()->assertSee('Finalizada');
    }
}
