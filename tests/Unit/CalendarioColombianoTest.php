<?php
namespace Tests\Unit;

use App\Services\CalendarioColombiano as Calendario;
use App\Services\PlazoPeticion as Plazo;
use PHPUnit\Framework\TestCase;

class CalendarioColombianoTest extends TestCase
{
    public function test_festivos_2026_y_traslados(): void
    {
        $this->assertSame(['2026-01-01','2026-01-12','2026-03-23','2026-04-02','2026-04-03','2026-05-01','2026-05-18','2026-06-08','2026-06-15','2026-06-29','2026-07-20','2026-08-07','2026-08-17','2026-10-12','2026-11-02','2026-11-16','2026-12-08','2026-12-25'], Calendario::festivos(2026));
        $this->assertSame('2027-01-04',Calendario::sumar(Calendario::fecha('2026-12-31'),1)->format('Y-m-d'));
        $this->assertSame('2026-04-06',Calendario::sumar(Calendario::fecha('2026-04-01'),1)->format('Y-m-d'));
    }
    public function test_plazos_y_estado(): void
    {
        $this->assertSame('2026-12-18',Plazo::vencimiento('2026-12-03','Informacion'));
        $this->assertSame('2026-12-28',Plazo::vencimiento('2026-12-03','General'));
        $this->assertSame(30,Calendario::contar(Calendario::fecha('2026-12-03'),Calendario::fecha(Plazo::vencimiento('2026-12-03','Consulta'))));
        $this->assertSame('proxima',Plazo::indicador('2026-12-09','Recibida',Calendario::fecha('2026-12-03'))['clave']);
        $this->assertSame('hoy',Plazo::indicador('2026-12-09','Recibida',Calendario::fecha('2026-12-09'))['clave']);
        $this->assertSame('vencida',Plazo::indicador('2026-12-04','Recibida',Calendario::fecha('2026-12-05'))['clave']);
        $this->assertSame('finalizada',Plazo::indicador('2026-12-04','Respondida',Calendario::fecha('2026-12-05'))['clave']);
    }
}
