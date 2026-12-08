<?php

namespace App\Http\Controllers;

use App\Models\Ciudadano;

class ControladorCiudadano extends Controller
{
    public function listado()
    {
        abort_unless(auth('funcionario')->user()->esAdministrador(), 403);
        $ciudadanos = Ciudadano::with('ciudad')
            ->orderBy('Apellidos')
            ->paginate(15);

        return view('ciudadanos.listado', compact('ciudadanos'));
    }

    public function detalle(Ciudadano $ciudadano)
    {
        abort_unless(auth('funcionario')->user()->esAdministrador(), 403);
        return view('ciudadanos.detalle', compact('ciudadano'));
    }
}
