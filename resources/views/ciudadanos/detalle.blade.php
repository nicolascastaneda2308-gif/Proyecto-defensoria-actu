@extends('layouts.app')

@section('titulo', 'Detalle ciudadano')

@section('contenido')
    <div class="contenedor-ancho">

        <h2>Detalle del ciudadano</h2>

        <div class="row g-3 mt-1">
            
            <div class="col-md-6">
                <strong>Nombre</strong>
                <div>{{ $ciudadano->Nombres }} {{ $ciudadano->Apellidos }}</div>
            </div>

            <div class="col-md-6">
                <strong>Documento</strong>
                <div>{{ $ciudadano->TipoDocumento }} {{ $ciudadano->NumeroDocumento }}</div>
            </div>

            <div class="col-md-6">
                <strong>Correo</strong>
                <div>{{ $ciudadano->Correo }}</div>
            </div>

            <div class="col-md-6">
                <strong>Teléfono</strong>
                <div>{{ $ciudadano->Telefono }}</div>
            </div>

            <div class="col-md-6">
                <strong>Ciudad</strong>
                <div>{{ optional($ciudadano->ciudad)->Municipio }}</div>
            </div>

            <div class="col-md-6">
                <strong>Dirección</strong>
                <div>{{ $ciudadano->Direccion }}</div>
            </div>
        </div>

        <a href="{{ route('funcionarios.ciudadanos.listado') }}" class="btn btn-secondary mt-4">
            Volver
        </a>
        
    </div>
@endsection
