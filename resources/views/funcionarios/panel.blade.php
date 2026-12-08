@extends('layouts.app')

@section('titulo', 'Panel de funcionario')

@push('estilos')
<meta http-equiv="refresh" content="30">
@endpush

@section('contenido')
<div class="contenedor-ancho">

    <div class="panel-resumen"><div><small>GESTIÓN DE SOLICITUDES</small>
        <h2>{{ $actor->esAdministrador() ? 'Panel administrativo' : 'Panel de abogado' }}</h2>
        <p class="text-muted">Resumen de la gestión de la Defensoría del Pueblo.</p></div>
        <a class="btn" href="{{ route('funcionarios.pqrs.listado') }}">Abrir bandeja @include('layouts.icono',['nombre'=>'flecha'])</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-stat">
                <div class="card-body">
                    <span class="stat-icono">@include('layouts.icono',['nombre'=>'archivo'])</span><small>Total PQRS</small>
                    <h2>{{ $total }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat">
                <div class="card-body">
                    <span class="stat-icono">@include('layouts.icono',['nombre'=>'reloj'])</span><small>{{ $actor->esAdministrador() ? 'Sin asignar' : 'Por aceptar' }}</small>
                    <h2>{{ $recibidas }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat">
                <div class="card-body">
                    <span class="stat-icono">@include('layouts.icono',['nombre'=>'balanza'])</span><small>En trámite</small>
                    <h2>{{ $tramite }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat">
                <div class="card-body">
                    <span class="stat-icono">@include('layouts.icono',['nombre'=>'check'])</span><small>Respondidas/Cerradas</small>
                    <h2>{{ $respondidas }}</h2>
                </div>
            </div>
        </div>
    </div>

    <section class="panel-grafica" aria-labelledby="titulo-grafica">
        <h4 id="titulo-grafica">Distribución de la gestión</h4>
        <p class="text-muted small mb-2">Indicadores sobre el total de solicitudes visibles. Las categorías pueden solaparse.</p>
        @foreach([['Pendientes de aceptación',$pendientes],['En trámite',$tramite],['Respondidas o cerradas',$respondidas]] as [$etiqueta,$cantidad])
        <div class="grafica-fila"><span>{{ $etiqueta }}</span><strong>{{ $cantidad }} / {{ $total }}</strong><progress aria-label="{{ $etiqueta }}" value="{{ $cantidad }}" max="{{ max(1,$total) }}"></progress></div>
        @endforeach
    </section>
    <div class="alert alert-info">Pendientes de aceptación: <strong>{{ $pendientes }}</strong> · Casos urgentes abiertos: <strong>{{ $urgentes }}</strong>. Este panel se actualiza automáticamente cada 30 segundos; la bandeja de casos se actualiza al abrirla o recargarla.</div>
    <section class="mb-4" aria-labelledby="titulo-vencimientos">
        <h4 id="titulo-vencimientos">Control de vencimientos</h4>
        <p class="text-muted">Alertas de casos abiertos. El conteo utiliza días hábiles nacionales.</p>
        <div class="row g-3">
            @foreach([['vencida','Vencidas',$vencidas,'danger'],['hoy','Vencen hoy',$vencenHoy,'danger'],['proxima','Próximas (1–3 días)',$proximas,'warning'],['por_confirmar','Por confirmar',$porConfirmar,'secondary']] as [$filtro,$titulo,$cantidad,$color])
                <div class="col-6 col-lg-3">
                    <a class="card card-stat h-100 text-decoration-none text-body border-start border-4 border-{{ $color }}" href="{{ route('funcionarios.pqrs.listado',['vencimiento'=>$filtro]) }}">
                        <div class="card-body"><small>{{ $titulo }}</small><div class="fs-2 fw-bold text-{{ $color }}">{{ $cantidad }}</div><span class="small text-decoration-underline">Ver casos</span></div>
                    </a>
                </div>
            @endforeach
        </div>
        @if($urgentes > 0)
            <div class="alert alert-danger mt-3 mb-0"><strong>{{ $urgentes }} casos urgentes abiertos.</strong> Revisar de inmediato. <a class="alert-link" href="{{ route('funcionarios.pqrs.listado',['vencimiento'=>'urgente']) }}">Consultar urgentes</a>.</div>
        @endif
    </section>
    <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-dark" href="{{ route('funcionarios.pqrs.listado') }}">
            Gestionar PQRS
        </a>
        <a class="btn btn-outline-dark" href="{{ route('funcionarios.pqrs.listado', ['asignacion' => $actor->esAdministrador() ? 'Sin asignar' : 'Pendiente']) }}">{{ $actor->esAdministrador() ? 'Por asignar' : 'Por aceptar' }}</a>
        @if($actor->esAdministrador())
        <a class="btn btn-outline-dark" href="{{ route('funcionarios.abogados.listado') }}">Gestionar abogados</a>
        <a class="btn btn-outline-dark" href="{{ route('funcionarios.areas.listado') }}">Gestionar áreas</a>
        <a class="btn btn-outline-dark" href="{{ route('funcionarios.ciudadanos.listado') }}">
            Consultar ciudadanos
        </a>
        @endif
    </div>

    @if($actor->esAdministrador())
    <div class="alert alert-info mt-4 mb-0">
        Ciudadanos registrados: <strong>{{ $ciudadanos }}</strong>
    </div>
    @endif

</div>
@endsection
