<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Ciudad', function (Blueprint $table) {
            $table->increments('idCiudad'); // agregado AUTO_INCREMENT (el dump original no lo tenía)
            $table->string('Municipio', 25);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Ciudad');
    }
};
