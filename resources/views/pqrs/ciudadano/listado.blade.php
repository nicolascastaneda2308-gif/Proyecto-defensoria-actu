@extends('layouts.app')
@section('titulo', 'Mis PQRS')
@section('contenido')
<div class="contenedor-ancho">
<div class="panel-resumen"><div><small>PORTAL CIUDADANO</small><h2>Mis solicitudes</h2><p>Consulta el estado de tus solicitudes.</p></div><a href="{{ route('ciudadano.pqrs.crear') }}" class="btn">@include('layouts.icono',['nombre'=>'mas']) Nueva PQRS</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Radicado</th><th>Tipo</th><th>Asunto</th><th>Estado</th><th>Fecha</th><th>Plazo</th><th></th></tr></thead><tbody>
@forelse($pqrs as $solicitud)<tr><td><strong>{{ $solicitud->Radicado }}</strong></td><td>{{ $solicitud->Tipo }}</td><td>{{ $solicitud->Asunto }}</td><td><span class="badge text-bg-secondary">{{ $solicitud->estadoPublico() }}</span></td><td>{{ $solicitud->FechaRadicacion?->format('d/m/Y H:i') }}</td><td>@include('pqrs.partials.plazo', ['caso' => $solicitud])</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('ciudadano.pqrs.detalle', $solicitud) }}">Ver</a></td></tr>@empty<tr><td colspan="7" class="text-center py-4">Aún no tienes solicitudes.</td></tr>@endforelse
</tbody></table></div>{{ $pqrs->links() }}
</div>
@endsection
