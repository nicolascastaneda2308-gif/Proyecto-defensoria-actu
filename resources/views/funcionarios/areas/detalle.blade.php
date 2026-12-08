@extends('layouts.app')
@section('titulo', 'Detalle del área')
@section('contenido')
<div class="contenedor-ancho">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div><h2 class="mb-1">{{ $area->Nombre }}</h2><span class="badge {{ $area->Activa ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $area->Activa ? 'Activa' : 'Inactiva' }}</span></div>
        <a class="btn btn-outline-secondary" href="{{ route('funcionarios.areas.listado') }}">Volver a áreas</a>
    </div>
    @include('funcionarios.areas.mensajes')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3"><div class="card card-stat h-100"><div class="card-body"><small>Funcionarios</small><h2>{{ $area->funcionarios_count }}</h2></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card card-stat h-100"><div class="card-body"><small>Abogados</small><h2>{{ $area->abogados_count }}</h2></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card card-stat h-100"><div class="card-body"><small>Casos abiertos</small><h2>{{ $area->abiertos_count }}</h2></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card card-stat h-100"><div class="card-body"><small>Total asignados actualmente</small><h2>{{ $area->casos_count }}</h2></div></div></div>
    </div>
    <form method="POST" action="{{ route('funcionarios.areas.actualizar', $area) }}" class="border rounded p-3 mb-3">
        @csrf @method('PUT')
        <h5>Editar área</h5>
        <div class="row g-3">
            <div class="col-md-8"><label for="Nombre" class="form-label">Nombre</label><input id="Nombre" name="Nombre" class="form-control" maxlength="100" required value="{{ old('Nombre', $area->Nombre) }}"></div>
            <div class="col-md-4"><label for="Nivel" class="form-label">Nivel</label><input id="Nivel" name="Nivel" class="form-control" maxlength="50" required value="{{ old('Nivel', $area->Nivel) }}"></div>
            <div class="col-12"><label for="Descripcion" class="form-label">Descripción</label><textarea id="Descripcion" name="Descripcion" class="form-control" rows="3" maxlength="5000" required>{{ old('Descripcion', $area->Descripcion) }}</textarea></div>
            <div class="col-12"><button class="btn btn-ciudadano">Guardar cambios</button></div>
        </div>
    </form>
    <form method="POST" action="{{ route('funcionarios.areas.estado', $area) }}" class="border rounded p-3 mb-4">
        @csrf @method('PATCH')
        <input type="hidden" name="Activa" value="{{ $area->Activa ? 0 : 1 }}">
        <h5>Disponibilidad del área</h5>
        <p class="small text-muted">La desactivación no elimina el área. Solo se permite cuando no tiene funcionarios vinculados.</p>
        <button class="btn {{ $area->Activa ? 'btn-outline-danger' : 'btn-outline-success' }}" @disabled($area->Activa && $area->funcionarios_count > 0)>{{ $area->Activa ? 'Desactivar área' : 'Activar área' }}</button>
        @if($area->Activa && $area->funcionarios_count > 0)<p class="small text-muted mt-2 mb-0">Hay personal vinculado. Traslada los abogados primero. Si existen otros funcionarios, el área debe permanecer activa.</p>@endif
    </form>
    <h5>Personal del área</h5>
    <p class="small text-muted">Los traslados conservan las solicitudes, especialidad e historial del abogado. Las estadísticas reflejan su área actual, no la histórica.</p>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Funcionario</th><th>Cargo</th><th>Especialidad</th><th>Traslado</th></tr></thead><tbody>
        @forelse($personal as $funcionario)
        <tr><td>{{ $funcionario->Nombres }} {{ $funcionario->Apellidos }}</td><td>{{ $funcionario->Cargo }}</td><td>{{ $funcionario->Especialidad ?? 'No aplica' }}</td><td>
            @if($funcionario->esAbogado() && $destinos->isNotEmpty())
                <form method="POST" action="{{ route('funcionarios.abogados.area', $funcionario) }}" class="d-flex gap-2 flex-wrap">
                    @csrf @method('PATCH')
                    <select name="idArea" class="form-select" aria-label="Área de destino de {{ $funcionario->Nombres }} {{ $funcionario->Apellidos }}" required><option value="">Área de destino</option>@foreach($destinos as $destino)<option value="{{ $destino->getKey() }}">{{ $destino->Nombre }}</option>@endforeach</select>
                    <button class="btn btn-outline-dark btn-sm">Trasladar</button>
                </form>
            @else
                <span class="text-muted small">{{ $funcionario->esAbogado() ? 'No hay otras áreas activas' : 'No aplica' }}</span>
            @endif
        </td></tr>
        @empty<tr><td colspan="4">No hay funcionarios vinculados.</td></tr>@endforelse
    </tbody></table></div>
    {{ $personal->links() }}
</div>
@endsection
