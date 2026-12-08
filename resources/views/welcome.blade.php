@extends('layouts.app')
@section('titulo', 'Inicio | Defensoría del Pueblo')

@section('contenido')
<main class="pagina-inicio">
<section class="hero-inicio">
    <div class="container contenedor-inicio">
        <div class="row align-items-center gy-4 gx-lg-5">
            <div class="col-lg-7">
                <span class="etiqueta-hero">ATENCIÓN Y ORIENTACIÓN CIUDADANA</span>
                <h1>Tu voz cuenta.<br><span>Estamos para escucharte.</span></h1>
                <p class="hero-text">
                    Plataforma digital para presentar y consultar solicitudes, peticiones, quejas,
                    reclamos, sugerencias y denuncias de manera sencilla y organizada.
                </p>
                <div class="acciones-hero d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('ciudadano.iniciarSesion') }}" class="btn btn-hero">Ingresar como ciudadano</a>
                    <a href="{{ route('ciudadano.registro') }}" class="btn btn-hero-secundario">Crear una cuenta</a>
                </div>
                <div class="mini-info mt-4">
                    <span>✓ Radicación digital</span>
                    <span>✓ Consulta de estado</span>
                    <span>✓ Atención organizada</span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="hero-card-top">
                        <span class="icono-circulo">@include('layouts.icono',['nombre'=>'marca'])</span>
                        <div>
                            <small>PORTAL CIUDADANO</small>
                            <h3>Atención en línea</h3>
                        </div>
                    </div>
                    <p>Realiza tus trámites desde un solo lugar y conserva el número de radicado para consultar el avance de tu solicitud.</p>
                    <div class="paso-visual"><span>01</span><div><strong>Presenta</strong><small>Tu solicitud</small></div></div>
                    <div class="paso-visual"><span>02</span><div><strong>Consulta</strong><small>Su estado</small></div></div>
                    <div class="paso-visual"><span>03</span><div><strong>Recibe</strong><small>La respuesta</small></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="servicios" class="seccion">
    <div class="container contenedor-inicio">
        <div class="text-center encabezado-seccion">
            <span class="eyebrow">NUESTROS SERVICIOS</span>
            <h2>Encuentra la atención que necesitas</h2>
            <p>Consulta las opciones disponibles para gestionar tus solicitudes de forma rápida y clara.</p>
        </div>
        <div class="row g-3 g-lg-4">
            <div class="col-sm-6 col-xl-3">
                <div class="servicio-card h-100"><div class="servicio-icono">@include('layouts.icono',['nombre'=>'archivo'])</div><h3>Petición</h3><p>Presenta una solicitud para recibir información, orientación o una actuación.</p><a href="{{ route('ciudadano.iniciarSesion') }}">Realizar solicitud →</a></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="servicio-card h-100"><div class="servicio-icono">@include('layouts.icono',['nombre'=>'mensaje'])</div><h3>Queja</h3><p>Registra una queja y deja constancia de la situación que deseas poner en conocimiento.</p><a href="{{ route('ciudadano.iniciarSesion') }}">Presentar queja →</a></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="servicio-card h-100"><div class="servicio-icono">@include('layouts.icono',['nombre'=>'alerta'])</div><h3>Reclamo</h3><p>Comunica una inconformidad para que pueda ser revisada y gestionada.</p><a href="{{ route('ciudadano.iniciarSesion') }}">Presentar reclamo →</a></div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="servicio-card h-100"><div class="servicio-icono">@include('layouts.icono',['nombre'=>'check'])</div><h3>Sugerencia</h3><p>Comparte ideas que ayuden a mejorar la atención y los servicios.</p><a href="{{ route('ciudadano.iniciarSesion') }}">Enviar sugerencia →</a></div>
            </div>
        </div>
    </div>
</section>

<section id="como-funciona" class="seccion seccion-clara">
    <div class="container contenedor-inicio">
        <div class="row align-items-center gy-4 gx-lg-5">
            <div class="col-lg-5">
                <span class="eyebrow">PROCESO SIMPLE</span>
                <h2>¿Cómo funciona?</h2>
                <p class="text-muted">Nuestro portal organiza el proceso para que puedas hacer seguimiento de tu solicitud sin complicaciones.</p>
                <a href="{{ route('ciudadano.registro') }}" class="btn btn-ciudadano mt-2">Comenzar ahora</a>
            </div>
            <div class="col-lg-7">
                <div class="timeline">
                    <div class="timeline-item"><span>1</span><div><h4>Regístrate</h4><p>Crea tu cuenta con tus datos básicos.</p></div></div>
                    <div class="timeline-item"><span>2</span><div><h4>Radica</h4><p>Selecciona el tipo de solicitud, describe los hechos y envíala.</p></div></div>
                    <div class="timeline-item"><span>3</span><div><h4>Haz seguimiento</h4><p>Consulta el estado utilizando tu cuenta y número de radicado.</p></div></div>
                    <div class="timeline-item"><span>4</span><div><h4>Recibe respuesta</h4><p>Consulta la respuesta registrada por el funcionario encargado.</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="franja-accion">
    <div class="container contenedor-inicio d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div><h2>¿Necesitas presentar una solicitud?</h2><p>Ingresa al portal ciudadano y comienza tu trámite.</p></div>
        <a href="{{ route('ciudadano.iniciarSesion') }}" class="btn btn-light btn-lg fw-bold flex-shrink-0">Ingresar al portal</a>
    </div>
</section>

</main>

<footer class="footer py-4">
    <div class="container contenedor-inicio d-flex flex-column flex-md-row justify-content-between gap-3">
        <div><strong>Defensoría del Pueblo</strong><br><small>Portal de atención ciudadana · Proyecto académico</small></div>
        <div class="text-md-end"><small>Información, orientación y atención de solicitudes.</small></div>
    </div>
</footer>
@endsection

@push('estilos')
<link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
@endpush
