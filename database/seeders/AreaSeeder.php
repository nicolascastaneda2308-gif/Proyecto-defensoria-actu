<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            'Atención al Ciudadano' => 'Recepción y orientación de solicitudes ciudadanas.',
            'Gestión Jurídica' => 'Asesoramiento y gestión de casos jurídicos.',
            'Derechos Humanos' => 'Protección de los derechos fundamentales.',
            'Familia y Violencia Intrafamiliar' => 'Atención de conflictos familiares y violencia intrafamiliar.',
            'Infancia y Adolescencia' => 'Protección de los derechos de niños y adolescentes.',
            'Salud y Seguridad Social' => 'Atención de solicitudes relacionadas con servicios de salud.',
            'Asuntos Laborales' => 'Orientación y atención de conflictos laborales.',
            'Atención a Víctimas' => 'Orientación y acompañamiento a víctimas.',
            'Asuntos Penales' => 'Orientación jurídica en asuntos penales.',
            'Igualdad y No Discriminación' => 'Protección del derecho a la igualdad.',
            'Gestión Administrativa' => 'Administración y supervisión del sistema.',
            'Gestión Documental' => 'Organización y control de documentos.',
            'Tecnología y Sistemas' => 'Mantenimiento y seguridad de sistemas informáticos.',
        ];
        foreach ($areas as $nombre => $descripcion) {
            Area::firstOrCreate(['Nombre' => $nombre], ['Nivel' => 'Central', 'Descripcion' => $descripcion]);
        }
    }
}
