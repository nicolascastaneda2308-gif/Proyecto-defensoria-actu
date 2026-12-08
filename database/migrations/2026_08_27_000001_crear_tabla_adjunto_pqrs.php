<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('PQRS_Adjunto', function (Blueprint $table) {
            $table->increments('idAdjunto');
            $table->unsignedInteger('idPQRS');
            $table->string('nombreOriginal', 255);
            $table->string('nombreArchivo', 255);
            $table->string('ruta', 500);
            $table->string('tipoMime', 100);
            $table->unsignedBigInteger('tamano');
            $table->timestamp('FechaSubida')->useCurrent();

            $table->foreign('idPQRS')
                ->references('idPQRS')
                ->on('PQRS')
                ->cascadeOnDelete();

            $table->index('idPQRS');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('PQRS_Adjunto');
    }
};
