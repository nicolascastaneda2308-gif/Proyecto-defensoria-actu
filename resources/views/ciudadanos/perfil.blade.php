@extends('layouts.app')

@section('titulo', 'Mi perfil')

@section('contenido')
@php($usuario = auth('ciudadano')->user())

<div class="contenedor-ancho">
    <h2>Mi perfil</h2>
    <p class="text-muted">Información registrada en la plataforma.</p>

    <div class="row g-3">
        <div class="col-md-6">
            <strong>Nombre</strong>
            <div>{{ $usuario->Nombres }} {{ $usuario->Apellidos }}</div>
        </div>

        <div class="col-md-6">
            <strong>Documento</strong>
            <div>{{ $usuario->TipoDocumento }} {{ $usuario->NumeroDocumento }}</div>
        </div>

        <div class="col-md-6">
            <strong>Correo</strong>
            <div>{{ $usuario->Correo }}</div>
        </div>

        <div class="col-md-6">
            <strong>Teléfono</strong>
            <div>{{ $usuario->Telefono }}</div>
        </div>

        <div class="col-md-6">
            <strong>Ciudad</strong>
            <div>{{ optional($usuario->ciudad)->Municipio ?? 'No registrada' }}</div>
        </div>

        <div class="col-md-6">
            <strong>Dirección</strong>
            <div>{{ $usuario->Direccion }}</div>
        </div>
    </div>

    <a href="{{ route('ciudadano.pqrs.listado') }}" class="btn btn-dark mt-4">
        Consultar mis PQRS
    </a>
</div>
@endsection
