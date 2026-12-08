@extends('layouts.app')

@section('titulo', 'Registro de Ciudadanos')

@section('contenido')
<div class="contenedor-ancho">
    <h1 class="text-center mb-4">Registro de Ciudadanos</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('ciudadano.registro') }}">
        @csrf

        <div class="bg-dark text-white text-center p-2 rounded mb-3 fw-bold">
            INFORMACIÓN PERSONAL
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Tipo de Documento *</label>
                <select name="tipo_documento" class="form-select" required>
                    <option value="">Seleccione</option>
                    <option value="CC" @selected(old('tipo_documento') == 'CC')>Cédula de Ciudadanía</option>
                    <option value="TI" @selected(old('tipo_documento') == 'TI')>Tarjeta de Identidad</option>
                    <option value="CE" @selected(old('tipo_documento') == 'CE')>Cédula de Extranjería</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Número de Documento *</label>
                <input type="text" name="numero_documento" class="form-control" value="{{ old('numero_documento') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Nombres completos</label>
                <input type="text" name="nombres" class="form-control" value="{{ old('nombres') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellidos completos</label>
                <input type="text" name="apellidos" class="form-control" value="{{ old('apellidos') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Sexo Identificado</label>
                <select name="sexo" class="form-select">
                    <option value="M" @selected(old('sexo') == 'M')>Masculino</option>
                    <option value="F" @selected(old('sexo') == 'F')>Femenino</option>
                    <option value="O" @selected(old('sexo') == 'O')>Otro</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Número de Teléfono</label>
                <input type="tel" name="telefono" class="form-control" value="{{ old('telefono') }}" maxlength="15" required>
            </div>
        </div>

        <div class="bg-dark text-white text-center p-2 rounded mb-3 fw-bold">
            INFORMACIÓN DE RESIDENCIA
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Municipio de Residencia</label>
                <select name="ciudad_id" class="form-select" required>
                    <option value="">Seleccione</option>
                    @foreach ($ciudades as $ciudad)
                        <option value="{{ $ciudad->idCiudad }}" @selected(old('ciudad_id') == $ciudad->idCiudad)>
                            {{ $ciudad->Municipio }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Dirección de Residencia</label>
                <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}" maxlength="45" required>
            </div>
        </div>

        <div class="bg-dark text-white text-center p-2 rounded mb-3 fw-bold">
            ACCESO A LA PLATAFORMA
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" required>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required minlength="8">
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" required minlength="8">
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-dark px-4">Registrarme</button>
            <button type="reset" class="btn btn-secondary px-4">Limpiar</button>
        </div>
    </form>

    <p class="text-center mt-3 mb-0">
        ¿Ya tienes cuenta? <a href="{{ route('ciudadano.iniciarSesion') }}">Inicia sesion</a>
    </p>
</div>
@endsection
