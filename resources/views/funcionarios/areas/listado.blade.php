@extends('layouts.app')
@section('titulo', 'Gestión de áreas')
@section('contenido')
<div class="contenedor-ancho">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div><h2 class="mb-1">Gestión de áreas</h2><p class="text-muted mb-0">Organiza las dependencias y el personal jurídico.</p></div>
        <a href="{{ route('funcionarios.panel') }}" class="btn btn-outline-secondary">Volver al panel</a>
    </div>
    @include('funcionarios.areas.mensajes')
    <div class="row g-3 mb-4">
        <div class="col-sm-4"><div class="card card-stat h-100"><div class="card-body"><small>Total de áreas</small><h2 class="mb-0">{{ $total }}</h2></div></div></div>
        <div class="col-sm-4"><div class="card card-stat h-100"><div class="card-body"><small>Áreas activas</small><h2 class="text-success mb-0">{{ $activas }}</h2></div></div></div>
        <div class="col-sm-4"><div class="card card-stat h-100"><div class="card-body"><small>Áreas inactivas</small><h2 class="text-secondary mb-0">{{ $total - $activas }}</h2></div></div></div>
    </div>
    <form method="POST" action="{{ route('funcionarios.areas.guardar') }}" class="border rounded p-3 mb-4">
        @csrf
        <h5>Crear área</h5>
        <div class="row g-3">
            <div class="col-md-8"><label for="Nombre" class="form-label">Nombre</label><input id="Nombre" name="Nombre" class="form-control" maxlength="100" required value="{{ old('Nombre') }}"></div>
            <div class="col-md-4"><label for="Nivel" class="form-label">Nivel</label><input id="Nivel" name="Nivel" class="form-control" maxlength="50" required value="{{ old('Nivel', 'Central') }}"></div>
            <div class="col-12"><label for="Descripcion" class="form-label">Descripción</label><textarea id="Descripcion" name="Descripcion" class="form-control" rows="3" maxlength="5000" required>{{ old('Descripcion') }}</textarea></div>
            <div class="col-12"><button class="btn btn-ciudadano">Crear área</button></div>
        </div>
    </form>
    <h5>Áreas registradas</h5>
    <form method="GET" action="{{ route('funcionarios.areas.listado') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-6"><label for="buscar" class="form-label">Buscar por nombre</label><input id="buscar" name="buscar" class="form-control" value="{{ $filtros['buscar'] ?? '' }}" maxlength="100"></div>
        <div class="col-md-3"><label for="estado" class="form-label">Estado</label><select id="estado" name="estado" class="form-select"><option value="">Todos</option><option value="activa" @selected(($filtros['estado'] ?? '') === 'activa')>Activa</option><option value="inactiva" @selected(($filtros['estado'] ?? '') === 'inactiva')>Inactiva</option></select></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-dark">Filtrar</button><a class="btn btn-outline-secondary" href="{{ route('funcionarios.areas.listado') }}">Limpiar</a></div>
    </form>
    <p class="text-muted small">Los casos se cuentan según el área actual del funcionario responsable. Las solicitudes sin asignar no pertenecen a un área.</p>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Área</th><th>Estado</th><th>Personal</th><th>Abogados</th><th>Casos abiertos / total</th><th>Acción</th></tr></thead>
        <tbody>
        @forelse($areas as $area)
            <tr><td><strong>{{ $area->Nombre }}</strong><div class="small text-muted">{{ $area->Nivel }}</div></td><td><span class="badge {{ $area->Activa ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $area->Activa ? 'Activa' : 'Inactiva' }}</span></td><td>{{ $area->funcionarios_count }}</td><td>{{ $area->abogados_count }}</td><td>{{ $area->abiertos_count }} / {{ $area->casos_count }}</td><td><a class="btn btn-outline-dark btn-sm" href="{{ route('funcionarios.areas.detalle', $area) }}">Gestionar</a></td></tr>
        @empty
            <tr><td colspan="6">No hay áreas con estos filtros.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $areas->links() }}
</div>
@endsection
