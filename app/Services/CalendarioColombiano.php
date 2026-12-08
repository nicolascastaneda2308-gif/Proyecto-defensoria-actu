<?php

namespace App\Services;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;

/** Calendario ordinario de lunes a viernes, con festivos nacionales (Ley 51 de 1983). */
final class CalendarioColombiano
{
    private static array $festivos = [];

    public static function fecha(string $fecha): DateTimeImmutable
    {
        return new DateTimeImmutable(substr($fecha, 0, 10).' 00:00:00', new DateTimeZone('America/Bogota'));
    }

    public static function hoy(): DateTimeImmutable
    {
        return new DateTimeImmutable('today', new DateTimeZone('America/Bogota'));
    }

    public static function festivos(int $anio): array
    {
        if (isset(self::$festivos[$anio])) return self::$festivos[$anio];
        $fechas = [];
        foreach (['01-01','05-01','07-20','08-07','12-08','12-25'] as $dia) {
            $fechas[] = "$anio-$dia";
        }
        foreach (['01-06','03-19','06-29','08-15','10-12','11-01','11-11'] as $dia) {
            $fechas[] = self::lunes(self::fecha("$anio-$dia"))->format('Y-m-d');
        }
        // Computus gregoriano: domingo de Pascua, sin extensiones PHP adicionales.
        $a=$anio%19; $b=intdiv($anio,100); $c=$anio%100; $d=intdiv($b,4); $e=$b%4;
        $f=intdiv($b+8,25); $g=intdiv($b-$f+1,3); $h=(19*$a+$b-$d-$g+15)%30;
        $i=intdiv($c,4); $k=$c%4; $l=(32+2*$e+2*$i-$h-$k)%7;
        $m=intdiv($a+11*$h+22*$l,451); $n=$h+$l-7*$m+114;
        $pascua=self::fecha(sprintf('%04d-%02d-%02d',$anio,intdiv($n,31),$n%31+1));
        $fechas[]=$pascua->modify('-3 days')->format('Y-m-d');
        $fechas[]=$pascua->modify('-2 days')->format('Y-m-d');
        foreach ([39,60,68] as $dias) {
            $fechas[]=self::lunes($pascua->modify("+$dias days"))->format('Y-m-d');
        }
        $fechas=array_values(array_unique($fechas));
        sort($fechas);
        return self::$festivos[$anio]=$fechas;
    }

    private static function lunes(DateTimeImmutable $fecha): DateTimeImmutable
    {
        return $fecha->format('N') === '1' ? $fecha : $fecha->modify('next monday');
    }

    public static function habil(DateTimeInterface $fecha): bool
    {
        return (int)$fecha->format('N') <= 5 && !in_array($fecha->format('Y-m-d'), self::festivos((int)$fecha->format('Y')), true);
    }

    /** No incluye el día de radicación. */
    public static function sumar(DateTimeImmutable $desde, int $dias): DateTimeImmutable
    {
        if ($dias < 0) throw new InvalidArgumentException('El plazo no puede ser negativo.');
        while ($dias > 0) {
            $desde=$desde->modify('+1 day');
            if (self::habil($desde)) $dias--;
        }
        return $desde;
    }

    /** Días hábiles en el intervalo (desde, hasta]. */
    public static function contar(DateTimeImmutable $desde, DateTimeImmutable $hasta): int
    {
        $dias=0;
        while ($desde < $hasta) {
            $desde=$desde->modify('+1 day');
            if (self::habil($desde)) $dias++;
        }
        return $dias;
    }
}
