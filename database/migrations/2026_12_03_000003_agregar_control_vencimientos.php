<?php

use App\Services\PlazoPeticion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Se puede reintentar si MySQL interrumpe una modificación de esquema.
        if (!Schema::hasColumn('PQRS','ModalidadPlazo')) {
            Schema::table('PQRS', fn (Blueprint $table) => $table->string('ModalidadPlazo',20)->default('General'));
        }
        if (!Schema::hasColumn('PQRS','FechaVencimiento')) {
            Schema::table('PQRS', fn (Blueprint $table) => $table->date('FechaVencimiento')->nullable());
        }
        if (!Schema::hasColumn('PQRS','PlazoConfirmado')) {
            Schema::table('PQRS', fn (Blueprint $table) => $table->boolean('PlazoConfirmado')->default(false));
        }
        // Los casos históricos se estiman desde la fecha registrada, sin cambiar responsables ni estados.
        DB::table('PQRS')->whereNull('FechaVencimiento')->whereNotNull('FechaRadicacion')->chunkById(200, function ($casos) {
            foreach ($casos as $caso) {
                DB::table('PQRS')->where('idPQRS',$caso->idPQRS)->whereNull('FechaVencimiento')->update([
                    'FechaVencimiento'=>PlazoPeticion::vencimiento($caso->FechaRadicacion,$caso->ModalidadPlazo),
                ]);
            }
        }, 'idPQRS');
    }
    public function down(): void
    {
        Schema::table('PQRS', fn (Blueprint $table) => $table->dropColumn(['ModalidadPlazo','FechaVencimiento','PlazoConfirmado']));
    }
};
