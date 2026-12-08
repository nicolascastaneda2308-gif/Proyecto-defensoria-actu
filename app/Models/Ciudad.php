<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    protected $table = 'Ciudad';
    protected $primaryKey = 'idCiudad';
    public $timestamps = false;

    protected $fillable = ['Municipio'];

    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'idCiudad', 'idCiudad');
    }
}

