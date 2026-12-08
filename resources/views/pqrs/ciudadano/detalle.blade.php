@extends('layouts.app')
@section('titulo', 'Consulta de radicado')
@section('contenido')
<div class="contenedor-ancho"><div class="d-flex justify-content-between"><h2>Consulta de radicado</h2><span class="badge text-bg-dark fs-6">{{ $pqrs->estadoPublico() }}</span></div>
@php
    $estadoSeguimiento = $pqrs->estadoPublico();
    $pasoSeguimiento = in_array($estadoSeguimiento, ['Respondida','Cerrada'], true) ? 4 : ($estadoSeguimiento === 'En trámite' || $estadoSeguimiento === 'En tramite' ? 3 : ($estadoSeguimiento === 'Asignada - pendiente de aceptación' ? 2 : 1));
@endphp
<ol class="seguimiento-ui" aria-label="Seguimiento de la solicitud">
    @foreach(['Radicada','Asignación','En trámite','Respuesta o cierre'] as $indice=>$etapa)
    <li @class(['completo'=>$indice+1 <= $pasoSeguimiento,'actual'=>$indice+1 === $pasoSeguimiento]) @if($indice+1 === $pasoSeguimiento) aria-current="step" @endif><span>{{ str_pad($indice+1,2,'0',STR_PAD_LEFT) }}</span><strong>{{ $etapa }}</strong></li>
    @endforeach
</ol>
<div class="alert alert-info mt-3"><strong>Radicado:</strong> {{ $pqrs->Radicado }}</div>
<p><strong>Tipo:</strong> {{ $pqrs->Tipo }}</p><p><strong>Asunto:</strong> {{ $pqrs->Asunto }}</p><p><strong>Fecha:</strong> {{ $pqrs->FechaRadicacion?->format('d/m/Y H:i') }}</p><p><strong>Descripción:</strong><br>{{ $pqrs->Descripcion }}</p>
<div class="border rounded p-3 my-3">
    <h5>Plazo de respuesta</h5>
    <p class="mb-2">{{ \App\Services\PlazoPeticion::ETIQUETAS[$pqrs->ModalidadPlazo] ?? 'Por clasificar' }}</p>
    @include('pqrs.partials.plazo', ['caso' => $pqrs])
    <small class="text-muted d-block mt-2">Cálculo orientativo según términos generales. Las situaciones especiales requieren revisión.</small>
</div>
@if($pqrs->adjuntos->count())
<div class="card border-0 bg-light mt-4"><div class="card-body">
<h5 class="mb-3">Archivos adjuntos</h5>
<div class="list-group">
@foreach($pqrs->adjuntos as $archivoAdjunto)
<a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('ciudadano.pqrs.archivo.descargar', $archivoAdjunto) }}">
<span><strong>{{ $archivoAdjunto->nombreOriginal }}</strong><small class="text-muted d-block">{{ $archivoAdjunto->tamano_legible }} · {{ $archivoAdjunto->tipoMime }}</small></span><span>Descargar</span>
</a>
@endforeach
</div></div></div>
@endif
@if($pqrs->Respuesta)<div class="alert alert-success"><strong>Respuesta:</strong><br>{{ $pqrs->Respuesta }}</div>@else<div class="alert alert-secondary">La Defensoría del Pueblo aún no ha registrado una respuesta.</div>@endif
<a href="{{ route('ciudadano.pqrs.listado') }}" class="btn btn-secondary">Volver a mis PQRS</a></div>
@endsection
