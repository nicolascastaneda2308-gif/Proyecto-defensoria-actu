<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Funcionario', function (Blueprint $table) {
            $table->increments('idFuncionario'); // agregado AUTO_INCREMENT
            $table->unsignedInteger('idArea');
            $table->string('Nombres', 45);
            $table->string('Apellidos', 45);
            $table->string('Identificacion', 45);
            $table->string('Telefono', 15);
            $table->string('Cargo', 30);

            // Campos agregados para el login (no existían en el dump original)
            $table->string('Correo', 100)->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('idArea')->references('idArea')->on('Area');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Funcionario');
    }
};
