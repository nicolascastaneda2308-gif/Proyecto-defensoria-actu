@extends('layouts.app')

@section('titulo', 'Ingreso Ciudadanos')

@section('contenido')
<div class="contenedor-central">
    <div class="text-center mb-4">
        <div class="login-icono">D</div>
        <h3 class="mt-3 mb-1">Ingreso de Ciudadanos</h3>
        <p class="text-muted mb-0">Accede a tus PQRS y realiza seguimiento a tus solicitudes.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('ciudadano.iniciarSesion') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Correo electrónico</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" placeholder="correo@ejemplo.com" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-ciudadano w-100 mb-3">Ingresar</button>
    </form>

    <div class="accesos-login">
        <a href="{{ route('ciudadano.registro') }}" class="btn btn-outline-registro">Registrar usuario</a>
        <a href="{{ route('ciudadano.contrasena.solicitar') }}" class="btn btn-outline-recuperar">Olvidé mi contraseña</a>
    </div>
</div>
@endsection

@push('estilos')
<style>
    .login-icono {
        width: 54px;
        height: 54px;
        margin: 0 auto;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--turquesa), var(--azul));
        color: #fff;
        display: grid;
        place-items: center;
        font-size: 23px;
        font-weight: 900;
    }
    .accesos-login {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .btn-outline-registro,
    .btn-outline-recuperar {
        border-radius: 9px;
        font-weight: 700;
        padding: 9px 10px;
    }
    .btn-outline-registro {
        color: var(--azul);
        border-color: var(--azul);
    }
    .btn-outline-registro:hover {
        background: var(--azul);
        color: #fff;
    }
    .btn-outline-recuperar {
        color: var(--turquesa);
        border-color: var(--turquesa);
    }
    .btn-outline-recuperar:hover {
        background: var(--turquesa);
        color: #fff;
    }
    @media (max-width: 480px) {
        .accesos-login { grid-template-columns: 1fr; }
    }
</style>
@endpush
