@extends('layouts.app')
@section('titulo', 'Gestionar PQRS')
@section('contenido')
<div class="contenedor-ancho"><div class="d-flex justify-content-between align-items-center"><h2>{{ $pqrs->Radicado }}</h2><span class="badge text-bg-dark fs-6">{{ $pqrs->Estado }}</span></div>
<div class="row mt-3"><div class="col-md-7"><h5>Solicitud</h5><p><strong>Ciudadano:</strong> {{ $pqrs->ciudadano->Nombres }} {{ $pqrs->ciudadano->Apellidos }}</p><p><strong>Tipo:</strong> {{ $pqrs->Tipo }}</p><p><strong>Asunto:</strong> {{ $pqrs->Asunto }}</p><p><strong>Fecha:</strong> {{ $pqrs->FechaRadicacion?->format('d/m/Y H:i') }}</p><div class="border rounded p-3 bg-light">{{ $pqrs->Descripcion }}</div>
@if($pqrs->adjuntos->count())
<div class="mt-4"><h6>Archivos de soporte</h6><div class="list-group">
@foreach($pqrs->adjuntos as $archivoAdjunto)
<a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('funcionarios.pqrs.archivo.descargar', $archivoAdjunto) }}">
<span><strong>{{ $archivoAdjunto->nombreOriginal }}</strong><small class="text-muted d-block">{{ $archivoAdjunto->tamano_legible }} · {{ $archivoAdjunto->tipoMime }}</small></span><span>Descargar</span>
</a>
@endforeach
</div></div>
@endif
</div>
<div class="col-md-5 mt-3 mt-md-0">
<h5>Gestión del caso</h5>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<p><strong>Categoría:</strong> {{ $pqrs->Categoria ?? 'Por clasificar' }}<br><strong>Prioridad:</strong> {{ $pqrs->Prioridad }}<br><strong>Asignación:</strong> {{ $pqrs->EstadoAsignacion }}<br><strong>Responsable:</strong> {{ $pqrs->funcionario ? $pqrs->funcionario->Nombres . ' ' . $pqrs->funcionario->Apellidos : 'Sin asignar' }}</p>
<div class="border rounded p-3 mb-3">
    <h6>Control de vencimiento</h6>
    <p class="mb-2">{{ \App\Services\PlazoPeticion::ETIQUETAS[$pqrs->ModalidadPlazo] ?? 'Por clasificar' }} · {{ \App\Services\PlazoPeticion::MODALIDADES[$pqrs->ModalidadPlazo] ?? '—' }} días hábiles</p>
    @include('pqrs.partials.plazo', ['caso' => $pqrs])
    @if($pqrs->Prioridad === 'Urgente' && !in_array($pqrs->Estado, ['Respondida','Cerrada'], true))
        <div class="alert alert-danger mt-2 mb-0">Atención prioritaria: revisar de inmediato y adoptar las medidas aplicables. No esperar al vencimiento general.</div>
    @endif
    @if($actor->esAdministrador() && !in_array($pqrs->Estado, ['Respondida','Cerrada'], true))
        <form class="mt-3" method="POST" action="{{ route('funcionarios.pqrs.plazo', $pqrs) }}">
            @csrf @method('PATCH')
            <label for="modalidad-plazo" class="form-label">Confirmar o corregir modalidad</label>
            <select id="modalidad-plazo" name="modalidad" class="form-select mb-2" required>
                @foreach(\App\Services\PlazoPeticion::ETIQUETAS as $clave => $etiqueta)
                    <option value="{{ $clave }}" @selected(old('modalidad', $pqrs->ModalidadPlazo) === $clave)>{{ $etiqueta }}</option>
                @endforeach
            </select>
            <label for="motivo-plazo" class="form-label">Justificación de la revisión</label>
            <textarea id="motivo-plazo" name="motivo_plazo" class="form-control mb-2" minlength="5" maxlength="2000" rows="2" required>{{ old('motivo_plazo') }}</textarea>
            <button class="btn btn-outline-dark w-100">Confirmar plazo</button>
        </form>
    @endif
    <small class="text-muted d-block mt-2">La remisión no reinicia el plazo. Términos ordinarios; revisar prórrogas, suspensiones y otras reglas especiales fuera de este cálculo.</small>
</div>
@if(!in_array($pqrs->Estado, ['Respondida','Cerrada'], true))
    @if($actor->esAdministrador())
    <form class="border rounded p-3 mb-3" method="POST" action="{{ route('funcionarios.pqrs.asignar', $pqrs) }}">@csrf
        <h6>Clasificar y asignar</h6>
        <label class="form-label" for="categoria">Categoría</label>
        <select id="categoria" name="categoria" class="form-select mb-2" required><option value="">Seleccione</option>
        @foreach(config('casos.categorias') as $categoria => $rama)<option value="{{ $categoria }}" @selected(old('categoria', $pqrs->Categoria) === $categoria)>{{ $categoria }} — {{ $rama }}</option>@endforeach</select>
        <label class="form-label" for="prioridad">Prioridad</label><select id="prioridad" name="prioridad" class="form-select mb-2">@foreach(config('casos.prioridades') as $prioridad)<option @selected(old('prioridad', $pqrs->Prioridad) === $prioridad)>{{ $prioridad }}</option>@endforeach</select>
        <label class="form-label" for="responsable">Abogado</label>
        <select id="responsable" name="idFuncionario" class="form-select mb-2"><option value="">Seleccione</option>@foreach($funcionarios as $funcionario) @if((int)$funcionario->idFuncionario !== (int)$pqrs->idFuncionario)<option value="{{ $funcionario->idFuncionario }}" @selected((string)old('idFuncionario') === (string)$funcionario->idFuncionario)>{{ $funcionario->Nombres }} {{ $funcionario->Apellidos }} — {{ $funcionario->Especialidad ?? 'Sin especialidad' }}{{ $especialidad && $funcionario->Especialidad === $especialidad ? ' (sugerido)' : '' }}</option>@endif @endforeach</select>
        <div class="form-text mb-2">Especialidad sugerida según el tema actual: {{ $especialidad ?? 'Seleccione según la categoría' }}. Si el tema cambia, revise la especialidad antes de asignar.</div>
        <label class="form-label" for="motivo-admin">Justificación (obligatoria al reasignar o elegir otra especialidad)</label><textarea id="motivo-admin" name="motivo" maxlength="2000" class="form-control mb-3" rows="3">{{ old('motivo') }}</textarea>
        <button class="btn btn-dark w-100 mb-2">Asignar caso</button>
        <button class="btn btn-outline-dark w-100" formaction="{{ route('funcionarios.pqrs.clasificar', $pqrs) }}">Guardar solo clasificación</button>
        @if($funcionarios->isEmpty())<a href="{{ route('funcionarios.abogados.listado') }}" class="d-block mt-2">Registrar un abogado primero</a>@endif
    </form>
    @elseif($actor->esAbogado())
        @if($pqrs->EstadoAsignacion === 'Pendiente')
        <form method="POST" action="{{ route('funcionarios.pqrs.aceptar', $pqrs) }}" class="mb-3">@csrf<button class="btn btn-success w-100">Aceptar caso</button></form>
        @endif
        <form method="POST" action="{{ route('funcionarios.pqrs.remitir', $pqrs) }}" class="border rounded p-3 mb-3">@csrf
            <h6>Remitir a otro abogado</h6><label class="form-label" for="destino">Destinatario</label><select id="destino" name="idFuncionario" required class="form-select mb-2"><option value="">Seleccione</option>@foreach($funcionarios as $funcionario) @if((int)$funcionario->idFuncionario !== (int)$actor->idFuncionario)<option value="{{ $funcionario->idFuncionario }}">{{ $funcionario->Nombres }} {{ $funcionario->Apellidos }} — {{ $funcionario->Especialidad ?? 'Sin especialidad' }}</option>@endif @endforeach</select>
            <label class="form-label" for="motivo-remision">Motivo de remisión</label><textarea id="motivo-remision" name="motivo" minlength="5" maxlength="2000" required class="form-control mb-2" rows="3">{{ old('motivo') }}</textarea><button class="btn btn-outline-dark w-100">Remitir caso</button>
        </form>
    @endif
@endif
@if($pqrs->EstadoAsignacion === 'Aceptada' && $pqrs->Estado !== 'Cerrada' && ($actor->esAdministrador() || $actor->esAbogado()))
<form method="POST" action="{{ route('funcionarios.pqrs.actualizar', $pqrs) }}" class="border rounded p-3">@csrf @method('PUT')
<label class="form-label" for="estado">Estado</label><select id="estado" name="estado" class="form-select mb-3">@foreach($pqrs->Estado === 'Respondida' ? ['Respondida','Cerrada'] : ['En tramite','Respondida'] as $estado)<option @selected($pqrs->Estado === $estado)>{{ $estado }}</option>@endforeach</select>
<label class="form-label" for="respuesta">Respuesta para el ciudadano</label><textarea id="respuesta" name="respuesta" rows="6" maxlength="20000" class="form-control mb-3">{{ old('respuesta', $pqrs->Respuesta) }}</textarea><button class="btn btn-dark w-100">Guardar gestión</button></form>
@endif
@if($pqrs->Respuesta)<p class="mt-3"><strong>Respuesta registrada:</strong> {{ $pqrs->Respuesta }}</p>@endif
</div></div>
<h5 class="mt-4">Historial interno del caso</h5>
<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Fecha</th><th>Acción</th><th>Realizada por</th><th>Origen / destino</th><th>Motivo</th></tr></thead><tbody>
@forelse($pqrs->historial as $evento)<tr><td>{{ $evento->Fecha?->format('d/m/Y H:i') }}</td><td>{{ $evento->Accion }}</td><td>{{ $evento->actor?->Nombres }} {{ $evento->actor?->Apellidos }}</td><td>{{ $evento->origen?->Nombres }} {{ $evento->origen?->Apellidos }} → {{ $evento->destino?->Nombres }} {{ $evento->destino?->Apellidos }}</td><td>{{ $evento->Motivo ?? '—' }}</td></tr>@empty<tr><td colspan="5">Sin movimientos registrados.</td></tr>@endforelse
</tbody></table></div>
<a href="{{ route('funcionarios.pqrs.listado') }}" class="btn btn-secondary mt-4">Volver</a></div>
@endsection
