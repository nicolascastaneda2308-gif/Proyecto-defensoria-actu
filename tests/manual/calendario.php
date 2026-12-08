<?php
// Prueba independiente: php tests/manual/calendario.php (no requiere Composer ni BD).
require __DIR__.'/../../app/Services/CalendarioColombiano.php';
require __DIR__.'/../../app/Services/PlazoPeticion.php';
use App\Services\CalendarioColombiano as C;
use App\Services\PlazoPeticion as P;
$n=0;
function comprobar($esperado,$actual): void { global $n; if ($esperado!==$actual) throw new RuntimeException(var_export([$esperado,$actual],true)); $n++; }
comprobar(['2026-01-01','2026-01-12','2026-03-23','2026-04-02','2026-04-03','2026-05-01','2026-05-18','2026-06-08','2026-06-15','2026-06-29','2026-07-20','2026-08-07','2026-08-17','2026-10-12','2026-11-02','2026-11-16','2026-12-08','2026-12-25'], C::festivos(2026));
comprobar('2027-01-04',C::sumar(C::fecha('2026-12-31'),1)->format('Y-m-d'));
comprobar('2026-04-06',C::sumar(C::fecha('2026-04-01'),1)->format('Y-m-d'));
comprobar('2026-12-18',P::vencimiento('2026-12-03','Informacion'));
comprobar('2026-12-28',P::vencimiento('2026-12-03','General'));
comprobar(30,C::contar(C::fecha('2026-12-03'),C::fecha(P::vencimiento('2026-12-03','Consulta'))));
foreach ([['2026-12-09','Recibida','2026-12-03','proxima'],['2026-12-09','Recibida','2026-12-09','hoy'],['2026-12-04','Recibida','2026-12-05','vencida'],['2026-12-04','Respondida','2026-12-05','finalizada'],['2026-12-28','Recibida','2026-12-03','vigente'],[null,'Recibida','2026-12-03','sin_fecha']] as [$v,$e,$h,$r]) comprobar($r,P::indicador($v,$e,C::fecha($h))['clave']);
// Verificación cruzada de la Pascua contra la extensión calendar, cuando exista.
if (function_exists('easter_days')) for ($y=2000;$y<=2100;$y++) {
    $p=C::fecha("$y-03-21")->modify('+'.easter_days($y,CAL_EASTER_ALWAYS_GREGORIAN).' days');
    comprobar(true,in_array($p->modify('-3 days')->format('Y-m-d'),C::festivos($y),true));
}
echo "$n comprobaciones correctas.\n";
