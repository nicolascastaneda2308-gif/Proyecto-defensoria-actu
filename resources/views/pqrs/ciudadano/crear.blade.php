@extends('layouts.app')

@section('titulo', 'Nueva PQRS')

@section('contenido')
<div class="contenedor-ancho">

    <h2>Radicar una PQRS</h2>
    <p class="text-muted">
        Describe claramente tu solicitud. El sistema generará un número de radicado.
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('ciudadano.pqrs.guardar') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select" required>
                    <option value="">Seleccione</option>
                    @foreach(['Peticion','Queja','Reclamo','Sugerencia','Denuncia'] as $tipo)
                        <option value="{{ $tipo }}" @selected(old('tipo') === $tipo)>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-8">
                <label class="form-label">Asunto</label>
                <input 
                    name="asunto" 
                    class="form-control" 
                    maxlength="150" 
                    value="{{ old('asunto') }}" 
                    required
                >
            </div>

            <div class="col-12">
                <label for="modalidad" class="form-label">Modalidad de la petición</label>
                <select id="modalidad" name="modalidad" class="form-select">
                    @foreach(\App\Services\PlazoPeticion::ETIQUETAS as $clave => $etiqueta)
                        <option value="{{ $clave }}" @selected(old('modalidad', 'General') === $clave)>{{ $etiqueta }} ({{ \App\Services\PlazoPeticion::MODALIDADES[$clave] }} días hábiles)</option>
                    @endforeach
                </select>
                <div class="form-text">Si tienes dudas, selecciona petición general. El administrador verificará la modalidad y el plazo aplicable.</div>
            </div>
            <div class="col-12">
                <label for="categoria" class="form-label">Tema de la solicitud (opcional)</label>
                <select id="categoria" name="categoria" class="form-select">
                    <option value="">No estoy seguro / prefiero que lo clasifiquen</option>
                    @foreach(config('casos.categorias') as $categoria => $especialidad)
                        <option value="{{ $categoria }}" @selected(old('categoria') === $categoria)>{{ $categoria }}</option>
                    @endforeach
                </select>
                <div class="form-text">El administrador revisará la clasificación. Este portal no sustituye los servicios de emergencia.</div>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción de los hechos y solicitud</label>
                <textarea 
                    name="descripcion" 
                    rows="7" 
                    class="form-control" 
                    required
                >{{ old('descripcion') }}</textarea>
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label fw-semibold">
                Archivos de soporte 
                <span class="text-muted fw-normal">(opcional)</span>
            </label>
            <input 
                type="file" 
                name="adjuntos[]" 
                class="form-control" 
                multiple 
                accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx"
            >
            <div class="form-text">
                Puedes adjuntar hasta 5 archivos. Formatos: JPG, PNG, WEBP, PDF, DOC, DOCX, XLS y XLSX. 
                Máximo 10 MB por archivo.
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-dark">Radicar solicitud</button>
            <a class="btn btn-secondary" href="{{ route('ciudadano.pqrs.listado') }}">
                Cancelar
            </a>
        </div>
    </form>

</div>
@endsection

