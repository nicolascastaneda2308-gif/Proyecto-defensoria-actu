<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControladorAutenticacionFuncionario extends Controller
{
    public function mostrarInicioSesion()
    {
        return view('auth.funcionario-inicio-sesion');
    }

    public function iniciarSesion(Request $solicitud)
    {
        $solicitud->validate([
            'correo' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credenciales = [
            'Correo' => $solicitud->correo,
            'password' => $solicitud->password,
        ];

        if (Auth::guard('funcionario')->attempt($credenciales, $solicitud->boolean('recordar'))) {
            $solicitud->session()->regenerate();
            return redirect()->intended(route('funcionarios.panel'));
        }

        return back()->withErrors([
            'correo' => 'Las credenciales no coinciden con ningún funcionario registrado.',
        ])->onlyInput('correo');
    }

    public function cerrarSesion(Request $solicitud)
    {
        Auth::guard('funcionario')->logout();
        $solicitud->session()->invalidate();
        $solicitud->session()->regenerateToken();

        return redirect()->route('funcionario.iniciarSesion');
    }
}
