<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matriz_datas', function (Blueprint $table) {
            $table->id();
            $table->text('HERRAMIENTA')->nullable();
            $table->text('SERVIDOR_BD')->nullable();
            $table->text('AMBIENTE')->nullable();
            $table->text('SISTEMA_OPERATIVO')->nullable();
            $table->text('APLICACION')->nullable();
            $table->text('EVENTO')->nullable();
            $table->text('COMPONENTE')->nullable();
            $table->text('SIGNIFICADO')->nullable();
            $table->text('ACCION_EJECUTAR')->nullable();
            $table->text('URGENCIA')->nullable();
            $table->text('IMPACTO')->nullable();
            $table->text('GRUPO_GESTION_SD')->nullable();
            $table->text('CATEGORIA_SD')->nullable();
            $table->text('CORREO')->nullable();
            $table->text('GRUPO_WHATSAPP')->nullable();
            $table->text('ADMON_INDRA')->nullable();
            $table->text('ADMON_TANGO')->nullable();
            $table->text('OBSERVACIONES')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriz_datas');
    }
};
