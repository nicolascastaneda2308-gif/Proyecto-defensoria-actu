<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('PQRS', function (Blueprint $table) {
            $table->increments('idPQRS');
            $table->unsignedInteger('idCiudadano');
            $table->unsignedInteger('idFuncionario')->nullable();
            $table->string('Radicado', 30)->unique();
            $table->enum('Tipo', ['Peticion', 'Queja', 'Reclamo', 'Sugerencia', 'Denuncia']);
            $table->string('Asunto', 150);
            $table->text('Descripcion');
            $table->enum('Estado', ['Recibida', 'En revision', 'En tramite', 'Respondida', 'Cerrada'])->default('Recibida');
            $table->text('Respuesta')->nullable();
            $table->timestamp('FechaRadicacion')->useCurrent();
            $table->timestamp('FechaActualizacion')->nullable();
            $table->foreign('idCiudadano')->references('idCiudadano')->on('Ciudadano')->cascadeOnDelete();
            $table->foreign('idFuncionario')->references('idFuncionario')->on('Funcionario')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('PQRS');
    }
};
