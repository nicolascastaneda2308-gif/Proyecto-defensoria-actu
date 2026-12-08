@extends('layouts.app')

@section('titulo', 'Ingreso Funcionarios')

@section('contenido')
<div class="contenedor-central">
    <h3 class="mb-4 text-center">Ingreso de Funcionarios</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('funcionario.iniciarSesion') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="recordar" class="form-check-input" id="recordar">
            <label class="form-check-label" for="recordar">Recordarme</label>
        </div>

        <button type="submit" class="btn btn-dark w-100">Ingresar</button>
    </form>
</div>
@endsection