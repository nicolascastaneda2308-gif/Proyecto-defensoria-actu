@extends('layouts.app')

@section('titulo', 'Recuperar contraseña')

@section('contenido')
<div class="contenedor-central">
    <div class="text-center mb-4">
        <div class="recuperacion-icono">↻</div>
        <h3 class="mt-3 mb-2">¿Olvidaste tu contraseña?</h3>
        <p class="text-muted mb-0">Ingresa el correo de tu cuenta ciudadana y te enviaremos un enlace para crear una nueva contraseña.</p>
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

    <form method="POST" action="{{ route('ciudadano.contrasena.correo') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Correo electrónico</label>
            <input type="email" name="correo" class="form-control form-control-lg" value="{{ old('correo') }}" placeholder="correo@ejemplo.com" required autofocus>
        </div>

        <button type="submit" class="btn btn-recuperar w-100 mb-3">Enviar enlace de recuperación</button>
    </form>

    <div class="text-center">
        <a class="enlace-secundario" href="{{ route('ciudadano.iniciarSesion') }}">Volver al inicio de sesión</a>
    </div>
</div>
@endsection

@push('estilos')
<style>
    .recuperacion-icono {
        width: 58px;
        height: 58px;
        margin: 0 auto;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--turquesa), var(--azul));
        color: #fff;
        display: grid;
        place-items: center;
        font-size: 30px;
        font-weight: 700;
    }
    .btn-recuperar {
        background: var(--turquesa);
        border-color: var(--turquesa);
        color: #fff;
        font-weight: 700;
        border-radius: 9px;
        padding: 11px 18px;
    }
    .btn-recuperar:hover {
        background: #118385;
        border-color: #118385;
        color: #fff;
    }
    .enlace-secundario { color: var(--azul); font-weight: 700; text-decoration: none; }
    .enlace-secundario:hover { color: var(--turquesa); }
</style>
@endpush
