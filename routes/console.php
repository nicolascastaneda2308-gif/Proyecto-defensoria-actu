<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('casos:crear-admin', function () {
    $correo = trim((string) $this->ask('Correo del administrador'));
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 100 || \App\Models\Funcionario::where('Correo', $correo)->exists()) {
        $this->error('Correo inválido o ya registrado. No se modificó ninguna cuenta.');
        return 1;
    }
    $identificacion = trim((string) $this->ask('Identificación'));
    $nombres = trim((string) $this->ask('Nombres'));
    $apellidos = trim((string) $this->ask('Apellidos'));
    $telefono = trim((string) $this->ask('Teléfono'));
    $password = (string) $this->secret('Contraseña (mínimo 10 caracteres)');
    $confirmacion = (string) $this->secret('Confirme la contraseña');
    if (!$identificacion || !$nombres || !$apellidos || !$telefono || mb_strlen($identificacion) > 45 || mb_strlen($nombres) > 45 || mb_strlen($apellidos) > 45 || strlen($telefono) > 15 || mb_strlen($password) < 10 || strlen($password) > 72 || $password !== $confirmacion || \App\Models\Funcionario::where('Identificacion', $identificacion)->exists()) {
        $this->error('Datos inválidos, identificación repetida o contraseñas diferentes.');
        return 1;
    }
    $area = \App\Models\Area::firstOrCreate(['Nombre'=>'Atención al Ciudadano'], ['Nivel'=>'Central', 'Descripcion'=>'Área de atención ciudadana']);
    \App\Models\Funcionario::create(['idArea'=>$area->getKey(), 'Nombres'=>$nombres, 'Apellidos'=>$apellidos, 'Identificacion'=>$identificacion, 'Telefono'=>$telefono, 'Cargo'=>'Administrador', 'Correo'=>$correo, 'password'=>$password]);
    $this->info('Administrador creado. Ingrese por /funcionarios/iniciar-sesion.');
    return 0;
})->purpose('Crear un administrador interno con contraseña propia');
