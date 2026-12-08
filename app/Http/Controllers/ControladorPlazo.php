<?php

namespace App\Http\Controllers;

use App\Models\Pqrs;
use App\Services\PlazoPeticion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControladorPlazo extends Controller
{
    public function confirmar(Request $solicitud, Pqrs $pqrs)
    {
        $actor=$solicitud->user('funcionario');
        abort_unless($actor->esAdministrador(),403);
        $datos=$solicitud->validate([
            'modalidad'=>['required',Rule::in(array_keys(PlazoPeticion::MODALIDADES))],
            'motivo_plazo'=>['required','string','min:5','max:2000'],
        ]);
        DB::transaction(function () use ($actor,$pqrs,$datos) {
            $caso=Pqrs::lockForUpdate()->findOrFail($pqrs->getKey());
            abort_if(in_array($caso->Estado,['Respondida','Cerrada'],true),409,'El caso ya finalizó.');
            abort_unless($caso->FechaRadicacion,422,'No existe fecha de radicación.');
            $anterior=$caso->FechaVencimiento?->format('Y-m-d') ?? 'Sin fecha';
            $nuevo=PlazoPeticion::vencimiento($caso->FechaRadicacion->format('Y-m-d'),$datos['modalidad']);
            $caso->update(['ModalidadPlazo'=>$datos['modalidad'],'FechaVencimiento'=>$nuevo,'PlazoConfirmado'=>true]);
            $caso->historial()->create(['idActor'=>$actor->getKey(),'Accion'=>'Confirmación de plazo','Motivo'=>"{$caso->ModalidadPlazo}: $anterior → $nuevo. ".$datos['motivo_plazo']]);
        });
        return back()->with('success','Modalidad y plazo confirmados desde la radicación original.');
    }
}
