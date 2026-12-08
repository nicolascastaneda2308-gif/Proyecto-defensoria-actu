@php($indicador = $caso->indicadorPlazo())
<span class="badge text-bg-{{ $indicador['color'] }} text-wrap text-start">{{ $indicador['texto'] }}</span>
@if($caso->FechaVencimiento)
    <small class="d-block text-muted">Límite: {{ $caso->FechaVencimiento->format('d/m/Y') }}</small>
@endif
@if(!$caso->PlazoConfirmado)
    <small class="d-block text-muted">Plazo estimado, por confirmar</small>
@endif
