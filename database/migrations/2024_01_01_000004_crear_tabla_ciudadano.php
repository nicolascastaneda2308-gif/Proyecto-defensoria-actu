<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Ciudadano', function (Blueprint $table) {
            $table->increments('idCiudadano'); // agregado AUTO_INCREMENT
            $table->unsignedInteger('idCiudad');
            $table->string('TipoDocumento', 45);
            $table->string('NumeroDocumento', 45)->unique();
            $table->string('Nombres', 45);
            $table->string('Apellidos', 45);
            $table->string('Correo', 45)->unique();
            $table->string('Telefono', 15);
            $table->string('Direccion', 45);
            $table->string('SexoIdentificado', 1);

            // Campo agregado para el login (no existía en el dump original)
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('idCiudad')->references('idCiudad')->on('Ciudad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Ciudadano');
    }
};
