<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\Pqrs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ControladorAsignacion extends Controller
{
    public function clasificar(Request $request, Pqrs $pqrs)
    {
        $actor = $request->user('funcionario');
        abort_unless($actor->esAdministrador(), 403);
        $datos = $request->validate([
            'categoria' => ['required', Rule::in(array_keys(config('casos.categorias')))],
            'prioridad' => ['required', Rule::in(config('casos.prioridades'))],
        ]);
        DB::transaction(function () use ($pqrs, $actor, $datos) {
            $caso = Pqrs::lockForUpdate()->findOrFail($pqrs->getKey());
            $this->abierto($caso);
            $caso->update(['Categoria' => $datos['categoria'], 'Prioridad' => $datos['prioridad'], 'Estado' => $caso->Estado === 'Recibida' ? 'En revision' : $caso->Estado, 'FechaActualizacion' => now()]);
            $caso->historial()->create(['idActor' => $actor->getKey(), 'Accion' => 'Clasificación', 'Motivo' => $datos['categoria'].' / '.$datos['prioridad']]);
        });
        return back()->with('success', 'Clasificación guardada. Revise los abogados sugeridos.');
    }

    public function asignar(Request $request, Pqrs $pqrs)
    {
        $actor = $request->user('funcionario');
        abort_unless($actor->esAdministrador(), 403);
        $datos = $request->validate([
            'categoria' => ['required', Rule::in(array_keys(config('casos.categorias')))],
            'prioridad' => ['required', Rule::in(config('casos.prioridades'))],
            'idFuncionario' => ['required', 'integer', 'exists:Funcionario,idFuncionario'],
            'motivo' => ['nullable', 'string', 'max:2000'],
        ]);
        DB::transaction(function () use ($pqrs, $actor, $datos) {
            $caso = Pqrs::lockForUpdate()->findOrFail($pqrs->getKey());
            $this->abierto($caso);
            $destino = Funcionario::abogados()->find($datos['idFuncionario']);
            if (!$destino) throw ValidationException::withMessages(['idFuncionario' => 'Seleccione un abogado válido.']);
            if ($caso->idFuncionario !== null && (int) $caso->idFuncionario === (int) $destino->getKey()) {
                throw ValidationException::withMessages(['idFuncionario' => 'Este abogado ya tiene el caso.']);
            }
            $motivo = trim($datos['motivo'] ?? '');
            if (($caso->idFuncionario !== null || $destino->Especialidad !== config('casos.categorias')[$datos['categoria']]) && $motivo === '') {
                throw ValidationException::withMessages(['motivo' => 'Justifique la reasignación o la elección de una especialidad diferente.']);
            }
            $caso->update(['Categoria' => $datos['categoria'], 'Prioridad' => $datos['prioridad']]);
            $this->transferir($caso, $actor, $destino, $motivo, $caso->idFuncionario ? 'Reasignación administrativa' : 'Asignación');
        });
        return back()->with('success', 'Caso asignado. El abogado lo verá en su bandeja de pendientes.');
    }

    public function aceptar(Request $request, Pqrs $pqrs)
    {
        $actor = $request->user('funcionario');
        abort_unless($actor->esAbogado(), 403);
        DB::transaction(function () use ($pqrs, $actor) {
            $caso = Pqrs::lockForUpdate()->findOrFail($pqrs->getKey());
            $this->responsable($caso, $actor);
            $this->abierto($caso);
            abort_unless($caso->EstadoAsignacion === 'Pendiente', 409, 'El caso no está pendiente de aceptación.');
            $caso->update(['EstadoAsignacion' => 'Aceptada', 'Estado' => 'En tramite', 'FechaActualizacion' => now()]);
            $caso->historial()->create(['idActor' => $actor->getKey(), 'idDestino' => $actor->getKey(), 'Accion' => 'Aceptación']);
        });
        return back()->with('success', 'Caso aceptado correctamente.');
    }

    public function remitir(Request $request, Pqrs $pqrs)
    {
        $actor = $request->user('funcionario');
        abort_unless($actor->esAbogado(), 403);
        $datos = $request->validate([
            'idFuncionario' => ['required', 'integer', 'exists:Funcionario,idFuncionario'],
            'motivo' => ['required', 'string', 'min:5', 'max:2000'],
        ]);
        DB::transaction(function () use ($pqrs, $actor, $datos) {
            $caso = Pqrs::lockForUpdate()->findOrFail($pqrs->getKey());
            $this->responsable($caso, $actor);
            $this->abierto($caso);
            $destino = Funcionario::abogados()->find($datos['idFuncionario']);
            if (!$destino || (int) $destino->getKey() === (int) $actor->getKey()) {
                throw ValidationException::withMessages(['idFuncionario' => 'Seleccione otro abogado válido.']);
            }
            $this->transferir($caso, $actor, $destino, $datos['motivo'], 'Remisión');
        });
        return redirect()->route('funcionarios.pqrs.listado')->with('success', 'Caso remitido. Ya no aparece entre sus casos asignados.');
    }

    private function transferir(Pqrs $caso, Funcionario $actor, Funcionario $destino, ?string $motivo, string $accion): void
    {
        $origen = $caso->idFuncionario;
        $caso->update(['idFuncionario' => $destino->getKey(), 'EstadoAsignacion' => 'Pendiente', 'Estado' => 'En revision', 'FechaActualizacion' => now()]);
        $caso->historial()->create(['idActor' => $actor->getKey(), 'idOrigen' => $origen, 'idDestino' => $destino->getKey(), 'Accion' => $accion, 'Motivo' => $motivo]);
    }

    private function responsable(Pqrs $caso, Funcionario $actor): void
    {
        abort_unless($caso->idFuncionario !== null && (int) $caso->idFuncionario === (int) $actor->getKey(), 403);
    }

    private function abierto(Pqrs $caso): void
    {
        abort_if(in_array($caso->Estado, ['Respondida', 'Cerrada'], true), 409, 'La solicitud ya fue respondida o cerrada.');
    }
}
