<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Ciudadano;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ControladorAutenticacionCiudadano extends Controller
{
    public function mostrarInicioSesion()
    {
        return view('auth.ciudadano-inicio-sesion');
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

        if (Auth::guard('ciudadano')->attempt($credenciales, $solicitud->boolean('recordar'))) {
            $solicitud->session()->regenerate();
            return redirect()->intended(route('ciudadano.perfil'));
        }

        return back()->withErrors([
            'correo' => 'Las credenciales no coinciden con ningún ciudadano registrado.',
        ])->onlyInput('correo');
    }

    public function mostrarRegistro()
    {
        $ciudades = \App\Models\Ciudad::orderBy('Municipio')->get();
        return view('auth.ciudadano-registro', compact('ciudades'));
    }

    public function registrar(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'ciudad_id' => ['required', 'exists:Ciudad,idCiudad'],
            'tipo_documento' => ['required', 'in:CC,TI,CE'],
            'numero_documento' => ['required', 'string', 'max:45', 'unique:Ciudadano,NumeroDocumento'],
            'nombres' => ['required', 'string', 'max:45'],
            'apellidos' => ['required', 'string', 'max:45'],
            'correo' => ['required', 'email', 'max:45', 'unique:Ciudadano,Correo'],
            'telefono' => ['required', 'string', 'max:15'],
            'direccion' => ['required', 'string', 'max:45'],
            'sexo' => ['required', 'in:M,F,O'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $ciudadano = Ciudadano::create([
            'idCiudad' => $datos['ciudad_id'],
            'TipoDocumento' => $datos['tipo_documento'],
            'NumeroDocumento' => $datos['numero_documento'],
            'Nombres' => $datos['nombres'],
            'Apellidos' => $datos['apellidos'],
            'Correo' => $datos['correo'],
            'Telefono' => $datos['telefono'],
            'Direccion' => $datos['direccion'],
            'SexoIdentificado' => $datos['sexo'],
            'password' => Hash::make($datos['password']),
        ]);

        Auth::guard('ciudadano')->login($ciudadano);

        return redirect()->route('ciudadano.perfil');
    }

    public function mostrarFormularioOlvideContrasena()
    {
        return view('auth.ciudadano-contrasena-olvidada');
    }

    public function enviarEnlaceRestablecimiento(Request $solicitud)
    {
        $solicitud->validate([
            'correo' => ['required', 'email'],
        ]);

        $estadoResultado = Password::broker('ciudadanos')->sendResetLink([
            'Correo' => $solicitud->correo,
        ]);

        if ($estadoResultado === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Te enviamos un enlace para restablecer su contraseña al correo indicado.');
        }

        return back()->withErrors([
            'correo' => match ($estadoResultado) {
                Password::INVALID_USER => 'No encontramos un ciudadano registrado con ese correo.',
                Password::RESET_THROTTLED => 'Ya se solicitó un enlace recientemente. Espera un momento antes de volver a intentarlo.',
                default => 'No fue posible enviar el enlace. Inténtalo nuevamente.',
            },
        ])->onlyInput('correo');
    }

    public function mostrarFormularioRestablecerContrasena(Request $solicitud, string $token)
    {
        return view('auth.ciudadano-restablecer-contrasena', [
            'token' => $token,
            'correo' => $solicitud->query('correo', ''),
        ]);
    }

    public function restablecerContrasena(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'token' => ['required'],
            'correo' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $estadoResultado = Password::broker('ciudadanos')->reset(
            [
                'Correo' => $datos['correo'],
                'password' => $datos['password'],
                'password_confirmation' => $solicitud->password_confirmation,
                'token' => $datos['token'],
            ],
            function (Ciudadano $ciudadano, string $password) {
                $ciudadano->password = $password;
                $ciudadano->save();
            }
        );

        if ($estadoResultado === Password::PASSWORD_RESET) {
            return redirect()->route('ciudadano.iniciarSesion')->with('status', 'Tu contraseña fue restablecida correctamente. Ya puedes iniciar sesión.');
        }

        return back()->withErrors([
            'correo' => match ($estadoResultado) {
                Password::INVALID_TOKEN => 'El enlace de restablecimiento no es válido o ya expiró.',
                Password::INVALID_USER => 'No encontramos un ciudadano con ese correo.',
                default => 'No fue posible restablecer la contraseña. Solicita un nuevo enlace.',
            },
        ]);
    }

    public function cerrarSesion(Request $solicitud)
    {
        Auth::guard('ciudadano')->logout();
        $solicitud->session()->invalidate();
        $solicitud->session()->regenerateToken();

        return redirect()->route('ciudadano.iniciarSesion');
    }
}
