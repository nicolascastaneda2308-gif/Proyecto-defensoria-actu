<?php

namespace App\Services;

use DateTimeImmutable;

final class PlazoPeticion
{
    public const MODALIDADES = ['General'=>15, 'Informacion'=>10, 'Consulta'=>30];
    public const ETIQUETAS = ['General'=>'Petición general', 'Informacion'=>'Información o documentos', 'Consulta'=>'Consulta a la autoridad'];

    public static function vencimiento(string $radicacion, string $modalidad): string
    {
        return CalendarioColombiano::sumar(CalendarioColombiano::fecha($radicacion), self::MODALIDADES[$modalidad])->format('Y-m-d');
    }

    public static function indicador(?string $vencimiento, string $estado, ?DateTimeImmutable $hoy=null): array
    {
        if (in_array($estado,['Respondida','Cerrada'],true)) return ['clave'=>'finalizada','texto'=>'Finalizada','color'=>'secondary'];
        if (!$vencimiento) return ['clave'=>'sin_fecha','texto'=>'Pendiente de calcular','color'=>'secondary'];
        $hoy ??= CalendarioColombiano::hoy();
        $fecha=CalendarioColombiano::fecha($vencimiento);
        if ($fecha < $hoy) {
            $dias=CalendarioColombiano::contar($fecha,$hoy);
            return ['clave'=>'vencida','texto'=>'Vencida'.($dias ? " · $dias días hábiles de retraso" : ''),'color'=>'danger'];
        }
        if ($fecha == $hoy) return ['clave'=>'hoy','texto'=>'Vence hoy','color'=>'danger'];
        $dias=CalendarioColombiano::contar($hoy,$fecha);
        return ['clave'=>$dias<=3?'proxima':'vigente','texto'=>$dias===1?'1 día hábil restante':"$dias días hábiles restantes",'color'=>$dias<=1?'danger':($dias<=3?'warning':'success')];
    }
}
