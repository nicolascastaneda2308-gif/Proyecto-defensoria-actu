Defensoría del Pueblo | Portal de atención ciudadana
{{ $titulo }}

{{ $saludo }}

@foreach ($parrafos as $parrafo)
{{ $parrafo }}

@endforeach
@if (!empty($enlace) && !empty($accion))
{{ $accion }}:
{{ $enlace }}

@endif
@if (!empty($aviso))
Importante: {{ $aviso }}

@endif
@if (!empty($nota))
{{ $nota }}

@endif
Cordialmente,
Equipo de atención ciudadana

Proyecto académico. Este mensaje se ha generado automáticamente.
