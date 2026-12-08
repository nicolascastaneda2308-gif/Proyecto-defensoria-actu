<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\Pqrs;
use App\Models\AdjuntoPqrs;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ControladorPqrs extends Controller
{
    public function listadoCiudadano(Request $solicitud)
    {
        $ciudadano = $solicitud->user('ciudadano');
        $pqrs = Pqrs::where('idCiudadano', $ciudadano->idCiudadano)
            ->latest('FechaRadicacion')->paginate(10);

        return view('pqrs.ciudadano.listado', compact('pqrs'));
    }

    public function crear()
    {
        return view('pqrs.ciudadano.crear');
    }

    public function guardar(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'tipo' => ['required', 'in:Peticion,Queja,Reclamo,Sugerencia,Denuncia'],
            'modalidad' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(\App\Services\PlazoPeticion::MODALIDADES))],
            'categoria' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(config('casos.categorias')))],
            'asunto' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'min:10'],
            'adjuntos' => ['nullable', 'array', 'max:5'],
            'adjuntos.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ]);

        $pqrs = Pqrs::create([
            'idCiudadano' => $solicitud->user('ciudadano')->idCiudadano,
            'Radicado' => $this->generarRadicado(),
            'Tipo' => $datos['tipo'],
            'ModalidadPlazo' => $datos['modalidad'] ?? 'General',
            'Categoria' => $datos['categoria'] ?? null,
            'Prioridad' => in_array($datos['categoria'] ?? null, ['Violencia intrafamiliar', 'Maltrato infantil', 'Amenazas'], true) ? 'Urgente' : 'Normal',
            'EstadoAsignacion' => 'Sin asignar',
            'Asunto' => $datos['asunto'],
            'Descripcion' => $datos['descripcion'],
            'Estado' => 'Recibida',
        ]);

        $this->guardarAdjuntos($solicitud, $pqrs);

        return redirect()->route('ciudadano.pqrs.detalle', $pqrs)->with('success', 'Solicitud radicada correctamente. Los archivos adjuntos fueron guardados.');
    }

    public function detalleCiudadano(Request $solicitud, Pqrs $pqrs)
    {
        abort_unless((int) $pqrs->idCiudadano === (int) $solicitud->user('ciudadano')->idCiudadano, 403);
        $pqrs->load('adjuntos');
        return view('pqrs.ciudadano.detalle', compact('pqrs'));
    }

    public function listadoFuncionario(Request $solicitud)
    {
        $consulta = Pqrs::visiblesPara($solicitud->user('funcionario'))->with(['ciudadano', 'funcionario'])->orderByRaw("CASE Prioridad WHEN 'Urgente' THEN 0 WHEN 'Alta' THEN 1 ELSE 2 END")->orderByRaw('CASE WHEN FechaVencimiento IS NULL THEN 1 ELSE 0 END')->orderBy('FechaVencimiento')->latest('FechaRadicacion');

        if (in_array($solicitud->input('vencimiento'), ['vencida','hoy','proxima','vigente','sin_fecha','por_confirmar','urgente','finalizada'], true)) {
            $consulta->porVencimiento($solicitud->input('vencimiento'));
        }
        if ($solicitud->filled('asignacion')) {
            $consulta->where('EstadoAsignacion', $solicitud->asignacion);
            if (in_array($solicitud->asignacion, ['Sin asignar', 'Pendiente'], true)) {
                $consulta->whereNotIn('Estado', ['Respondida', 'Cerrada']);
            }
        }
        if ($solicitud->filled('estado')) {
            $consulta->where('Estado', $solicitud->estado);
        }
        if ($solicitud->filled('tipo')) {
            $consulta->where('Tipo', $solicitud->tipo);
        }
        if ($solicitud->filled('buscar')) {
            $textoBuscar = $solicitud->buscar;
            $consulta->where(function ($consultaInterna) use ($textoBuscar) {
                $consultaInterna->where('Radicado', 'like', "%{$textoBuscar}%")
                  ->orWhere('Asunto', 'like', "%{$textoBuscar}%");
            });
        }

        $pqrs = $consulta->paginate(15)->withQueryString();
        return view('pqrs.funcionario.listado', compact('pqrs'));
    }

    public function detalleFuncionario(Request $solicitud, Pqrs $pqrs)
    {
        $actor = $solicitud->user('funcionario');
        abort_unless($pqrs->visiblePara($actor), 403);
        $especialidad = config('casos.categorias')[$pqrs->Categoria] ?? null;
        $funcionarios = Funcionario::abogados()->orderBy('Apellidos')->orderBy('Nombres')->get();
        $funcionarios = $funcionarios->sortBy(fn ($f) => $f->Especialidad === $especialidad ? 0 : 1);
        $pqrs->load(['adjuntos', 'ciudadano', 'funcionario', 'historial.actor', 'historial.origen', 'historial.destino']);
        return view('pqrs.funcionario.detalle', compact('pqrs', 'funcionarios', 'actor', 'especialidad'));
    }

    public function actualizar(Request $solicitud, Pqrs $pqrs)
    {
        $actor = $solicitud->user('funcionario');
        $datos = $solicitud->validate([
            'estado' => ['required', 'in:En tramite,Respondida,Cerrada'],
            'respuesta' => ['nullable', 'required_if:estado,Respondida,Cerrada', 'string', 'max:20000'],
        ]);
        DB::transaction(function () use ($pqrs, $actor, $datos) {
            $caso = Pqrs::lockForUpdate()->findOrFail($pqrs->getKey());
            abort_unless($caso->visiblePara($actor) && ($actor->esAdministrador() || $actor->esAbogado()), 403);
            abort_unless($caso->EstadoAsignacion === 'Aceptada', 409, 'Primero se debe aceptar el caso.');
            abort_unless($caso->Estado !== 'Cerrada', 409, 'El caso ya está cerrado.');
            abort_unless($datos['estado'] !== 'Cerrada' || $caso->Estado === 'Respondida', 422, 'Primero registre la respuesta.');
            abort_unless($caso->Estado !== 'Respondida' || $datos['estado'] !== 'En tramite', 422, 'No se puede retroceder el estado.');
            $caso->update(['Estado' => $datos['estado'], 'Respuesta' => $datos['respuesta'] ?? null, 'FechaActualizacion' => now()]);
            $caso->historial()->create(['idActor' => $actor->getKey(), 'Accion' => 'Gestión: '.$datos['estado']]);
        });
        return back()->with('success', 'PQRS actualizada correctamente.');
    }

    public function descargarAdjunto(Request $solicitud, AdjuntoPqrs $archivoAdjunto)
    {
        $pqrs = $archivoAdjunto->pqrs;

        if ($solicitud->routeIs('ciudadano.*')) {
            abort_unless((int) $pqrs->idCiudadano === (int) $solicitud->user('ciudadano')->idCiudadano, 403);
        } else {
            abort_unless($pqrs->visiblePara($solicitud->user('funcionario')), 403);
        }

        abort_unless(Storage::disk('local')->exists($archivoAdjunto->ruta), 404);

        return Storage::disk('local')->download(
            $archivoAdjunto->ruta,
            $archivoAdjunto->nombreOriginal,
            ['Content-Type' => $archivoAdjunto->tipoMime]
        );
    }

    private function guardarAdjuntos(Request $solicitud, Pqrs $pqrs): void
    {
        if (!$solicitud->hasFile('adjuntos')) {
            return;
        }

        foreach ($solicitud->file('adjuntos') as $archivo) {
            if (!$archivo->isValid()) {
                continue;
            }

            $nombreArchivo = Str::uuid() . '.' . strtolower($archivo->getClientOriginalExtension());
            $rutaArchivo = $archivo->storeAs('pqrs/' . $pqrs->Radicado, $nombreArchivo, 'local');

            AdjuntoPqrs::create([
                'idPQRS' => $pqrs->idPQRS,
                'nombreOriginal' => $archivo->getClientOriginalName(),
                'nombreArchivo' => $nombreArchivo,
                'ruta' => $rutaArchivo,
                'tipoMime' => $archivo->getMimeType() ?: 'application/octet-stream',
                'tamano' => $archivo->getSize(),
            ]);
        }
    }

    public function panel(Request $solicitud)
    {
        $actor = $solicitud->user('funcionario');
        $base = Pqrs::visiblesPara($actor);
        return view('funcionarios.panel', [
            'actor' => $actor,
            'total' => (clone $base)->count(),
            'recibidas' => (clone $base)->where('EstadoAsignacion', $actor->esAdministrador() ? 'Sin asignar' : 'Pendiente')->whereNotIn('Estado', ['Respondida', 'Cerrada'])->count(),
            'pendientes' => (clone $base)->where('EstadoAsignacion', 'Pendiente')->whereNotIn('Estado', ['Respondida', 'Cerrada'])->count(),
            'vencidas' => (clone $base)->porVencimiento('vencida')->count(),
            'vencenHoy' => (clone $base)->porVencimiento('hoy')->count(),
            'proximas' => (clone $base)->porVencimiento('proxima')->count(),
            'porConfirmar' => (clone $base)->porVencimiento('por_confirmar')->count(),
            'urgentes' => (clone $base)->where('Prioridad', 'Urgente')->whereNotIn('Estado', ['Respondida', 'Cerrada'])->count(),
            'tramite' => (clone $base)->where('Estado', 'En tramite')->count(),
            'respondidas' => (clone $base)->whereIn('Estado', ['Respondida', 'Cerrada'])->count(),
            'ciudadanos' => $actor->esAdministrador() ? \App\Models\Ciudadano::count() : null,
        ]);
    }

    private function generarRadicado(): string
    {
        do {
            $numeroRadicado = 'DEF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Pqrs::where('Radicado', $numeroRadicado)->exists());

        return $numeroRadicado;
    }
}
