<?php

namespace App\Models;

use App\Notifications\RestablecerContrasenaCiudadano;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Ciudadano extends Authenticatable implements CanResetPasswordContract
{
    use Notifiable, CanResetPassword;

    protected $table = 'Ciudadano';
    protected $primaryKey = 'idCiudadano';

    protected $fillable = [
        'idCiudad',
        'TipoDocumento',
        'NumeroDocumento',
        'Nombres',
        'Apellidos',
        'Correo',
        'Telefono',
        'Direccion',
        'SexoIdentificado',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'idCiudad', 'idCiudad');
    }

    public function username()
    {
        return 'Correo';
    }

    public function getEmailForPasswordReset()
    {
        return $this->Correo;
    }

    public function routeNotificationForMail($notification = null)
    {
        return $this->Correo;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new RestablecerContrasenaCiudadano($token));
    }
}
