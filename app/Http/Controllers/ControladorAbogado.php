<?php
namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ControladorAbogado extends Controller
{
    public function listado(Request $request)
    {
        abort_unless($request->user('funcionario')->esAdministrador(), 403);
        return view('funcionarios.abogados', [
            'abogados' => Funcionario::abogados()->with('area')->orderBy('Apellidos')->paginate(15),
            'areas' => Area::activas()->orderBy('Nombre')->get(),
            'especialidades' => array_unique(array_values(config('casos.categorias'))),
        ]);
    }
    public function guardar(Request $request)
    {
        abort_unless($request->user('funcionario')->esAdministrador(), 403);
        $datos = $request->validate([
            'idArea' => ['required', 'integer', Rule::exists('Area', 'idArea')->where('Activa', true)],
            'Nombres' => ['required', 'string', 'max:45'],
            'Apellidos' => ['required', 'string', 'max:45'],
            'Identificacion' => ['required', 'string', 'max:45', 'unique:Funcionario,Identificacion'],
            'Telefono' => ['required', 'string', 'max:15'],
            'Correo' => ['required', 'email', 'max:100', 'unique:Funcionario,Correo'],
            'Especialidad' => ['required', Rule::in(array_values(config('casos.categorias')))],
            'password' => ['required', 'confirmed', Password::min(10)],
        ]);
        DB::transaction(function () use ($datos) {
            $area = Area::lockForUpdate()->find($datos['idArea']);
            if (!$area || !$area->Activa) {
                throw ValidationException::withMessages(['idArea' => 'Seleccione un área activa.']);
            }
            Funcionario::create($datos + ['Cargo' => 'Abogado']);
        });
        return back()->with('success', 'Abogado registrado. Puede ingresar desde el acceso de funcionarios.');
    }
    public function especialidad(Request $request, Funcionario $abogado)
    {
        abort_unless($request->user('funcionario')->esAdministrador() && $abogado->esAbogado(), 403);
        $datos = $request->validate(['Especialidad' => ['required', Rule::in(array_values(config('casos.categorias')))]]);
        $abogado->update($datos);
        return back()->with('success', 'Especialidad actualizada.');
    }
}
