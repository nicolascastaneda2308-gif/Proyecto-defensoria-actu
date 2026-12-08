@extends('layouts.app')

@section('titulo', 'Ciudadanos')

@section('contenido')
<div class="contenedor-ancho">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Ciudadanos registrados</h2>
            <p class="text-muted mb-0">Consulta para funcionarios.</p>
        </div>
        <a href="{{ route('funcionarios.panel') }}" class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Correo</th>
                    <th>Ciudad</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($ciudadanos as $ciudadano)
                    <tr>
                        <td>{{ $ciudadano->Nombres }} {{ $ciudadano->Apellidos }}</td>
                        <td>{{ $ciudadano->TipoDocumento }} {{ $ciudadano->NumeroDocumento }}</td>
                        <td>{{ $ciudadano->Correo }}</td>
                        <td>{{ optional($ciudadano->ciudad)->Municipio }}</td>
                        <td>
                            <a class="btn btn-sm btn-primary" 
                               href="{{ route('funcionarios.ciudadanos.detalle', $ciudadano) }}">
                                Ver
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No hay ciudadanos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $ciudadanos->links() }}

</div>
@endsection
