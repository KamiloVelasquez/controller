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
        Schema::create('data_tiendas', function (Blueprint $table) {
            $table->id();
            $table->text('REGIONAL')->nullable();
            $table->text('DEPARTAMENTO')->nullable();
            $table->text('CIUDAD')->nullable();
            $table->text('TIENDA')->nullable();
            $table->text('SUCURSAL')->nullable();
            $table->text('CC')->nullable();
            $table->text('DIRECCION')->nullable();
            $table->text('HORARIO')->nullable();
            $table->text('ADMINISTRADOR')->nullable();
            $table->text('MOVIL')->nullable();
            $table->text('CORREO')->nullable();
            $table->text('COORDINADOR_OPERATIVO')->nullable();
            $table->text('MOVIL_COORDINADOR')->nullable();
            $table->text('CORREO_COORDINADOR')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_tiendas');
    }
};
