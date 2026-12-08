<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('Funcionario', function (Blueprint $table) {
            $table->string('Especialidad', 100)->nullable();
        });
        Schema::table('PQRS', function (Blueprint $table) {
            $table->string('Categoria', 100)->nullable();
            $table->string('Prioridad', 15)->default('Normal');
            $table->string('EstadoAsignacion', 20)->default('Sin asignar');
            $table->index(['idFuncionario', 'EstadoAsignacion'], 'pqrs_asignacion_idx');
        });
        Schema::create('HistorialCaso', function (Blueprint $table) {
            $table->increments('idHistorial');
            $table->unsignedInteger('idPQRS');
            $table->unsignedInteger('idActor')->nullable();
            $table->unsignedInteger('idOrigen')->nullable();
            $table->unsignedInteger('idDestino')->nullable();
            $table->string('Accion', 40);
            $table->text('Motivo')->nullable();
            $table->timestamp('Fecha')->useCurrent();
            $table->foreign('idPQRS')->references('idPQRS')->on('PQRS')->cascadeOnDelete();
            foreach (['idActor', 'idOrigen', 'idDestino'] as $campo) {
                $table->foreign($campo)->references('idFuncionario')->on('Funcionario')->nullOnDelete();
            }
        });
        // No se alteran los responsables ni los estados históricos de las PQRS.
        DB::table('PQRS')->whereNotNull('idFuncionario')->update(['EstadoAsignacion' => 'Pendiente']);
        DB::table('PQRS')->whereNotNull('idFuncionario')->whereIn('Estado', ['Respondida', 'Cerrada'])->update(['EstadoAsignacion' => 'Aceptada']);
    }
    public function down(): void
    {
        Schema::dropIfExists('HistorialCaso');
        Schema::table('PQRS', function (Blueprint $table) {
            $table->dropIndex('pqrs_asignacion_idx');
            $table->dropColumn(['Categoria', 'Prioridad', 'EstadoAsignacion']);
        });
        Schema::table('Funcionario', fn (Blueprint $table) => $table->dropColumn('Especialidad'));
    }
};
