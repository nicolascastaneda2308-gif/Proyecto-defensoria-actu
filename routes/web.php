<?php

use App\Http\Controllers\Auth\ControladorAutenticacionCiudadano;
use App\Http\Controllers\Auth\ControladorAutenticacionFuncionario;
use App\Http\Controllers\ControladorCiudadano;
use App\Http\Controllers\ControladorPqrs;
use App\Http\Controllers\ControladorAsignacion;
use App\Http\Controllers\ControladorAbogado;
use App\Http\Controllers\ControladorArea;
use App\Http\Controllers\ControladorPlazo;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('inicio');

Route::middleware('guest:funcionario')->group(function () {
    Route::get('/funcionarios/iniciar-sesion', [ControladorAutenticacionFuncionario::class, 'mostrarInicioSesion'])->name('funcionario.iniciarSesion');
    Route::post('/funcionarios/iniciar-sesion', [ControladorAutenticacionFuncionario::class, 'iniciarSesion']);
});
Route::post('/funcionarios/cerrar-sesion', [ControladorAutenticacionFuncionario::class, 'cerrarSesion'])->middleware('auth:funcionario')->name('funcionario.cerrarSesion');

Route::middleware('guest:ciudadano')->group(function () {
    Route::get('/ciudadanos/iniciar-sesion', [ControladorAutenticacionCiudadano::class, 'mostrarInicioSesion'])->name('ciudadano.iniciarSesion');
    Route::post('/ciudadanos/iniciar-sesion', [ControladorAutenticacionCiudadano::class, 'iniciarSesion']);
    Route::get('/ciudadanos/registro', [ControladorAutenticacionCiudadano::class, 'mostrarRegistro'])->name('ciudadano.registro');
    Route::post('/ciudadanos/registro', [ControladorAutenticacionCiudadano::class, 'registrar']);
    Route::get('/ciudadanos/contrasena/olvidada', [ControladorAutenticacionCiudadano::class, 'mostrarFormularioOlvideContrasena'])->name('ciudadano.contrasena.solicitar');
    Route::post('/ciudadanos/contrasena/correo', [ControladorAutenticacionCiudadano::class, 'enviarEnlaceRestablecimiento'])->name('ciudadano.contrasena.correo');
    Route::get('/ciudadanos/contrasena/restablecer/{token}', [ControladorAutenticacionCiudadano::class, 'mostrarFormularioRestablecerContrasena'])->name('ciudadano.contrasena.restablecer');
    Route::post('/ciudadanos/contrasena/restablecer', [ControladorAutenticacionCiudadano::class, 'restablecerContrasena'])->name('ciudadano.contrasena.actualizar');
});
Route::post('/ciudadanos/cerrar-sesion', [ControladorAutenticacionCiudadano::class, 'cerrarSesion'])->middleware('auth:ciudadano')->name('ciudadano.cerrarSesion');

Route::middleware('auth:ciudadano')->prefix('ciudadanos')->name('ciudadano.')->group(function () {
    Route::get('/perfil', fn () => view('ciudadanos.perfil'))->name('perfil');
    Route::get('/pqrs', [ControladorPqrs::class, 'listadoCiudadano'])->name('pqrs.listado');
    Route::get('/pqrs/crear', [ControladorPqrs::class, 'crear'])->name('pqrs.crear');
    Route::post('/pqrs', [ControladorPqrs::class, 'guardar'])->name('pqrs.guardar');
    Route::get('/pqrs/{pqrs}', [ControladorPqrs::class, 'detalleCiudadano'])->name('pqrs.detalle');
    Route::get('/archivos-adjuntos/{archivoAdjunto}', [ControladorPqrs::class, 'descargarAdjunto'])->name('pqrs.archivo.descargar');
});

Route::middleware('auth:funcionario')->prefix('funcionarios')->name('funcionarios.')->group(function () {
    Route::get('/areas', [ControladorArea::class, 'listado'])->name('areas.listado');
    Route::post('/areas', [ControladorArea::class, 'guardar'])->name('areas.guardar');
    Route::get('/areas/{area}', [ControladorArea::class, 'detalle'])->name('areas.detalle');
    Route::put('/areas/{area}', [ControladorArea::class, 'actualizar'])->name('areas.actualizar');
    Route::patch('/areas/{area}/estado', [ControladorArea::class, 'estado'])->name('areas.estado');
    Route::patch('/abogados/{abogado}/area', [ControladorArea::class, 'trasladar'])->name('abogados.area');
    Route::get('/abogados', [ControladorAbogado::class, 'listado'])->name('abogados.listado');
    Route::post('/abogados', [ControladorAbogado::class, 'guardar'])->name('abogados.guardar');
    Route::patch('/abogados/{abogado}', [ControladorAbogado::class, 'especialidad'])->name('abogados.especialidad');
    Route::patch('/pqrs/{pqrs}/plazo', [ControladorPlazo::class, 'confirmar'])->name('pqrs.plazo');
    Route::post('/pqrs/{pqrs}/clasificar', [ControladorAsignacion::class, 'clasificar'])->name('pqrs.clasificar');
    Route::post('/pqrs/{pqrs}/asignar', [ControladorAsignacion::class, 'asignar'])->name('pqrs.asignar');
    Route::post('/pqrs/{pqrs}/aceptar', [ControladorAsignacion::class, 'aceptar'])->name('pqrs.aceptar');
    Route::post('/pqrs/{pqrs}/remitir', [ControladorAsignacion::class, 'remitir'])->name('pqrs.remitir');
    Route::get('/panel', [ControladorPqrs::class, 'panel'])->name('panel');
    Route::get('/ciudadanos', [ControladorCiudadano::class, 'listado'])->name('ciudadanos.listado');
    Route::get('/ciudadanos/{ciudadano}', [ControladorCiudadano::class, 'detalle'])->name('ciudadanos.detalle');
    Route::get('/pqrs', [ControladorPqrs::class, 'listadoFuncionario'])->name('pqrs.listado');
    Route::get('/pqrs/{pqrs}', [ControladorPqrs::class, 'detalleFuncionario'])->name('pqrs.detalle');
    Route::put('/pqrs/{pqrs}', [ControladorPqrs::class, 'actualizar'])->name('pqrs.actualizar');
    Route::get('/archivos-adjuntos/{archivoAdjunto}', [ControladorPqrs::class, 'descargarAdjunto'])->name('pqrs.archivo.descargar');
});
