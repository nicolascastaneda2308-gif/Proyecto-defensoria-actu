<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ControladorArea extends Controller
{
    private function administrador(Request $request): void
    {
        abort_unless($request->user('funcionario')->esAdministrador(), 403);
    }

    public function listado(Request $request)
    {
        $this->administrador($request);
        $filtros = $request->validate(['buscar' => ['nullable', 'string', 'max:100'], 'estado' => ['nullable', Rule::in(['activa', 'inactiva'])]]);
        $areas = Area::withCount([
            'funcionarios',
            'funcionarios as abogados_count' => fn ($q) => $q->abogados(),
            'casos',
            'casos as abiertos_count' => fn ($q) => $q->whereNotIn('PQRS.Estado', ['Respondida', 'Cerrada']),
        ])->when($filtros['buscar'] ?? null, fn ($q, $buscar) => $q->where('Nombre', 'like', '%'.$buscar.'%'))
          ->when($filtros['estado'] ?? null, fn ($q, $estado) => $q->where('Activa', $estado === 'activa'))
          ->orderBy('Nombre')->paginate(15)->withQueryString();
        return view('funcionarios.areas.listado', [
            'areas' => $areas,
            'total' => Area::count(),
            'activas' => Area::activas()->count(),
            'filtros' => $filtros,
        ]);
    }

    private function datos(Request $request, ?Area $area = null): array
    {
        $nombre = Rule::unique('Area', 'Nombre');
        if ($area) $nombre->ignore($area->getKey(), 'idArea');
        return $request->validate([
            'Nombre' => ['required', 'string', 'max:100', $nombre],
            'Nivel' => ['required', 'string', 'max:50'],
            'Descripcion' => ['required', 'string', 'max:5000'],
        ]);
    }

    public function guardar(Request $request)
    {
        $this->administrador($request);
        $area = Area::create($this->datos($request) + ['Activa' => true]);
        return redirect()->route('funcionarios.areas.detalle', $area)->with('success', 'Área creada correctamente.');
    }

    public function detalle(Request $request, Area $area)
    {
        $this->administrador($request);
        $area->loadCount(['funcionarios', 'funcionarios as abogados_count' => fn ($q) => $q->abogados(), 'casos', 'casos as abiertos_count' => fn ($q) => $q->whereNotIn('PQRS.Estado', ['Respondida', 'Cerrada'])]);
        return view('funcionarios.areas.detalle', [
            'area' => $area,
            'personal' => $area->funcionarios()->orderBy('Apellidos')->paginate(15),
            'destinos' => Area::activas()->where('idArea', '!=', $area->getKey())->orderBy('Nombre')->get(),
        ]);
    }

    public function actualizar(Request $request, Area $area)
    {
        $this->administrador($request);
        $area->update($this->datos($request, $area));
        return back()->with('success', 'Datos del área actualizados.');
    }

    public function estado(Request $request, Area $area)
    {
        $this->administrador($request);
        $datos = $request->validate(['Activa' => ['required', 'boolean']]);
        DB::transaction(function () use ($area, $datos) {
            $actual = Area::lockForUpdate()->findOrFail($area->getKey());
            if (!(bool) $datos['Activa'] && $actual->funcionarios()->exists()) {
                throw ValidationException::withMessages(['Activa' => 'No se puede desactivar un área con funcionarios vinculados. Traslade primero a los abogados; las áreas con otros funcionarios deben permanecer activas.']);
            }
            $actual->update(['Activa' => (bool) $datos['Activa']]);
        });
        return back()->with('success', 'Estado del área actualizado.');
    }

    public function trasladar(Request $request, Funcionario $abogado)
    {
        $this->administrador($request);
        abort_unless($abogado->esAbogado(), 403);
        $datos = $request->validate(['idArea' => ['required', 'integer', Rule::exists('Area', 'idArea')->where('Activa', true)]]);
        DB::transaction(function () use ($abogado, $datos) {
            $destino = Area::lockForUpdate()->find($datos['idArea']);
            if (!$destino || !$destino->Activa) {
                throw ValidationException::withMessages(['idArea' => 'Seleccione un área activa.']);
            }
            $actual = Funcionario::lockForUpdate()->findOrFail($abogado->getKey());
            abort_unless($actual->esAbogado(), 403);
            if ((int) $actual->idArea === (int) $destino->getKey()) {
                throw ValidationException::withMessages(['idArea' => 'El abogado ya pertenece a esta área.']);
            }
            $actual->update(['idArea' => $destino->getKey()]);
        });
        return back()->with('success', 'Abogado trasladado. Conserva sus solicitudes y su historial.');
    }
}
