@extends('layouts.app')

@section('titulo', 'Nueva contraseña')

@section('contenido')
<div class="contenedor-central">
    <div class="text-center mb-4">
        <div class="recuperacion-icono">✓</div>
        <h3 class="mt-3 mb-2">Crear nueva contraseña</h3>
        <p class="text-muted mb-0">Escriba una nueva contraseña para recuperar el acceso a su cuenta ciudadana.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('ciudadano.contrasena.actualizar') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label fw-semibold">Correo electrónico</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo', $correo) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nueva contraseña</label>
            <input type="password" name="password" class="form-control" minlength="8" required autofocus>
            <div class="form-text">Mínimo 8 caracteres.</div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
        </div>

        <button type="submit" class="btn btn-recuperar w-100">Guardar nueva contraseña</button>
    </form>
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
        font-size: 26px;
        font-weight: 800;
    }
    .btn-recuperar {
        background: var(--turquesa);
        border-color: var(--turquesa);
        color: #fff;
        font-weight: 700;
        border-radius: 9px;
        padding: 11px 18px;
    }
    .btn-recuperar:hover { background: #118385; border-color: #118385; color: #fff; }
</style>
@endpush
