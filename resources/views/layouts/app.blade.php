<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Defensoría del Pueblo')</title>
    <script src="{{ asset('js/interfaz.js') }}"></script>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/contrasenas.css') }}" rel="stylesheet">
    @stack('estilos')
    <link href="{{ asset('css/institucional.css') }}" rel="stylesheet">
</head>
@php
    $esInicio = request()->routeIs('inicio');
    $esFuncionario = request()->routeIs('funcionarios.*') && auth('funcionario')->check();
    $esCiudadano = request()->routeIs('ciudadano.pqrs.*','ciudadano.perfil') && auth('ciudadano')->check();
    $esInterno = $esFuncionario || $esCiudadano;
    $esAcceso = !$esInterno && !$esInicio;
    $esRegistro = request()->routeIs('ciudadano.registro');
    $administrador = $esFuncionario && auth('funcionario')->user()->esAdministrador();
@endphp
<body class="{{ $esInterno ? 'vista-interna' : ($esAcceso ? 'vista-acceso' : 'vista-publica') }}">
<a class="salto-contenido" href="#contenido-principal">Saltar al contenido</a>
@if($esInterno)
<div class="app-shell">
    <aside class="offcanvas-lg offcanvas-start barra-lateral" tabindex="-1" id="menuLateral" aria-labelledby="tituloMenu">
        <div class="offcanvas-header d-lg-none"><span id="tituloMenu">Menú de navegación</span><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#menuLateral" aria-label="Cerrar menú"></button></div>
        <div class="offcanvas-body lateral-contenido">
            <a class="marca marca-lateral" href="{{ route('inicio') }}"><span class="marca-icono">@include('layouts.icono',['nombre'=>'marca'])</span><span>Defensoría<br><small>DEL PUEBLO</small></span></a>
            <div class="rol-lateral">{{ $esCiudadano ? 'Portal ciudadano' : ($administrador ? 'Administración' : 'Gestión jurídica') }}</div>
            <nav aria-label="Navegación del panel" class="menu-lateral">
                @if($esFuncionario)
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('funcionarios.panel')]) href="{{ route('funcionarios.panel') }}">@include('layouts.icono',['nombre'=>'panel']) <span>Resumen</span></a>
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('funcionarios.pqrs.*')]) href="{{ route('funcionarios.pqrs.listado') }}">@include('layouts.icono',['nombre'=>'archivo']) <span>Gestión de PQRS</span></a>
                    @if($administrador)
                    <span class="menu-seccion">GESTIÓN INTERNA</span>
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('funcionarios.abogados.*')]) href="{{ route('funcionarios.abogados.listado') }}">@include('layouts.icono',['nombre'=>'balanza']) <span>Abogados</span></a>
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('funcionarios.areas.*')]) href="{{ route('funcionarios.areas.listado') }}">@include('layouts.icono',['nombre'=>'areas']) <span>Áreas</span></a>
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('funcionarios.ciudadanos.*')]) href="{{ route('funcionarios.ciudadanos.listado') }}">@include('layouts.icono',['nombre'=>'persona']) <span>Ciudadanos</span></a>
                    @endif
                @else
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('ciudadano.pqrs.listado','ciudadano.pqrs.detalle')]) href="{{ route('ciudadano.pqrs.listado') }}">@include('layouts.icono',['nombre'=>'archivo']) <span>Mis solicitudes</span></a>
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('ciudadano.pqrs.crear')]) href="{{ route('ciudadano.pqrs.crear') }}">@include('layouts.icono',['nombre'=>'mas']) <span>Radicar solicitud</span></a>
                    <a @class(['enlace-lateral','activo'=>request()->routeIs('ciudadano.perfil')]) href="{{ route('ciudadano.perfil') }}">@include('layouts.icono',['nombre'=>'persona']) <span>Mi perfil</span></a>
                @endif
            </nav>
            <div class="lateral-pie"><small>PROYECTO ACADÉMICO</small><form method="POST" action="{{ route($esFuncionario ? 'funcionario.cerrarSesion' : 'ciudadano.cerrarSesion') }}">@csrf<button type="submit" class="enlace-lateral w-100">@include('layouts.icono',['nombre'=>'salir']) Cerrar sesión</button></form></div>
        </div>
    </aside>
    <div class="app-contenido">
        <header class="barra-superior"><button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Abrir menú">☰</button><div class="barra-titulo"><small>ESPACIO DE TRABAJO</small><strong>@if(request()->routeIs('funcionarios.panel')){{ $administrador ? 'Panel administrativo' : 'Panel de abogado' }}@else @yield('titulo') @endif</strong></div><div class="ms-auto d-flex align-items-center gap-2"><button class="btn tema-boton" type="button" data-tema aria-label="Cambiar tema" aria-pressed="false"><span class="tema-luna">@include('layouts.icono',['nombre'=>'luna'])</span><span class="tema-sol">@include('layouts.icono',['nombre'=>'sol'])</span></button><span class="avatar-ui" aria-hidden="true">@include('layouts.icono',['nombre'=>'persona'])</span><span class="d-none d-sm-inline small fw-semibold">{{ $esCiudadano ? 'Ciudadano' : ($administrador ? 'Administrador' : 'Abogado') }}</span></div></header>
        <main id="contenido-principal" tabindex="-1" class="zona-trabajo">@yield('contenido')</main>
        <footer class="pie-interno">Defensoría del Pueblo · Portal de atención ciudadana · Proyecto académico</footer>
    </div>
</div>
@else
<header class="cabecera-publica">
    <div class="franja-institucional"><div class="contenedor-inicio">PORTAL DE ATENCIÓN CIUDADANA <span>· Proyecto académico</span></div></div>
    <nav class="navbar navbar-expand-lg navbar-principal"><div class="container contenedor-inicio">
        <a class="marca" href="{{ route('inicio') }}"><span class="marca-icono">@include('layouts.icono',['nombre'=>'marca'])</span><span>Defensoría del Pueblo<small> TUS DERECHOS, NUESTRA PRIORIDAD</small></span></a>
        <div class="d-flex align-items-center gap-2 order-lg-3"><button type="button" class="btn tema-boton" data-tema aria-label="Cambiar tema" aria-pressed="false"><span class="tema-luna">@include('layouts.icono',['nombre'=>'luna'])</span><span class="tema-sol">@include('layouts.icono',['nombre'=>'sol'])</span></button><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú"><span class="navbar-toggler-icon"></span></button></div>
        <div class="collapse navbar-collapse order-lg-2" id="menuPrincipal"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
            <a class="nav-link" href="{{ route('inicio') }}#servicios">Servicios</a><a class="nav-link" href="{{ route('inicio') }}#como-funciona">¿Cómo funciona?</a>
            @auth('ciudadano')<a class="btn btn-ciudadano" href="{{ route('ciudadano.pqrs.listado') }}">Mi portal</a>@else <a class="btn btn-ciudadano" href="{{ route('ciudadano.iniciarSesion') }}">Ingresar</a>@endauth
            @auth('funcionario')<a class="nav-link" href="{{ route('funcionarios.panel') }}">Mi panel</a>@endauth
        </div></div>
    </div></nav>
</header>
@if($esAcceso)
<main id="contenido-principal" tabindex="-1" class="acceso-shell {{ $esRegistro ? 'acceso-registro' : '' }}">
    <aside class="acceso-editorial"><div class="acceso-trama"></div><div class="acceso-texto"><span class="acceso-sello">@include('layouts.icono',['nombre'=>'marca']) PORTAL DIGITAL</span><h1>Tus derechos,<br>nuestra prioridad.</h1><p>{{ request()->routeIs('funcionario.iniciarSesion') ? 'Gestiona y acompaña las solicitudes ciudadanas desde tu espacio de trabajo.' : 'Un espacio para hacer valer tus derechos y consultar el avance de tus solicitudes.' }}</p><div class="acceso-puntos"><span>@include('layouts.icono',['nombre'=>'check']) Atención organizada</span><span>@include('layouts.icono',['nombre'=>'check']) Seguimiento en línea</span></div></div><small>DEFENSORÍA DEL PUEBLO · PROYECTO ACADÉMICO</small></aside>
    <div class="acceso-formulario">@yield('contenido')</div>
</main>
@else
<div id="contenido-principal" tabindex="-1">@yield('contenido')</div>
@endif
@endif
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/contrasenas.js') }}" defer></script>
@stack('scripts')
</body>
</html>
