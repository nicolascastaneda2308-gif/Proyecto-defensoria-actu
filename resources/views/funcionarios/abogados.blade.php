@extends('layouts.app')
@section('titulo', 'Administrar abogados')
@section('contenido')
<div class="contenedor-ancho">
    <h2>Administrar abogados</h2><p class="text-muted">Registra cuentas internas y asigna una especialidad jurídica.</p>
    <a class="btn btn-outline-dark mb-3" href="{{ route('funcionarios.areas.listado') }}">Gestionar áreas</a>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('funcionarios.abogados.guardar') }}" class="border rounded p-3 mb-4">@csrf
    <h5>Nuevo abogado</h5><div class="row g-3">
    @foreach(['Nombres'=>'Nombres','Apellidos'=>'Apellidos','Identificacion'=>'Identificación','Telefono'=>'Teléfono','Correo'=>'Correo electrónico'] as $campo => $etiqueta)
    <div class="col-md-6"><label for="{{ $campo }}" class="form-label">{{ $etiqueta }}</label><input id="{{ $campo }}" name="{{ $campo }}" type="{{ $campo === 'Correo' ? 'email' : 'text' }}" value="{{ old($campo) }}" class="form-control" required></div>
    @endforeach
    <div class="col-md-6"><label for="idArea" class="form-label">Área</label><select id="idArea" name="idArea" class="form-select" required><option value="">Seleccione</option>@foreach($areas as $area)<option value="{{ $area->idArea }}" @selected((string)old('idArea') === (string)$area->idArea)>{{ $area->Nombre }}</option>@endforeach</select></div>
    <div class="col-md-6"><label for="Especialidad" class="form-label">Especialidad</label><select id="Especialidad" name="Especialidad" required class="form-select"><option value="">Seleccione</option>@foreach($especialidades as $rama)<option @selected(old('Especialidad') === $rama)>{{ $rama }}</option>@endforeach</select></div>
    <div class="col-md-6"><label for="password" class="form-label">Contraseña (mínimo 10 caracteres)</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="10" required class="form-control"></div>
    <div class="col-md-6"><label for="password_confirmation" class="form-label">Confirmar contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="10" required class="form-control"></div>
    <div class="col-12"><button class="btn btn-dark">Registrar abogado</button></div></div></form>
    <h5>Abogados registrados</h5>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nombre</th><th>Correo</th><th>Área</th><th>Especialidad</th></tr></thead><tbody>
    @forelse($abogados as $abogado)<tr><td>{{ $abogado->Nombres }} {{ $abogado->Apellidos }}</td><td>{{ $abogado->Correo }}</td><td>@if($abogado->area)<a href="{{ route('funcionarios.areas.detalle', $abogado->area) }}">{{ $abogado->area->Nombre }}</a>@else Sin área @endif</td><td><form method="POST" action="{{ route('funcionarios.abogados.especialidad', $abogado) }}" class="d-flex gap-2 flex-wrap">@csrf @method('PATCH')<select name="Especialidad" class="form-select" aria-label="Especialidad del abogado" required><option value="">Seleccione</option>@foreach($especialidades as $rama)<option @selected($abogado->Especialidad === $rama)>{{ $rama }}</option>@endforeach</select><button class="btn btn-outline-dark btn-sm">Guardar</button></form></td></tr>@empty<tr><td colspan="4">No hay abogados registrados.</td></tr>@endforelse
    </tbody></table></div>{{ $abogados->links() }}<a href="{{ route('funcionarios.panel') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
