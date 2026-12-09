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
        Schema::create('empleados', function (Blueprint $table) {
            $table->increments('IDempleado');
            $table->string('nombre');
            $table->string('primer_apellido');
            $table->string('segundo_apellido');
            $table->string('email')->unique();

            $table->integer('IDcargo');
            $table->integer('IDnivel');

            $table->date('fecha_contratacion');
            $table->string('foto')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('IDcargo')
                ->references('IDcargo')
                ->on('cargos');

            $table->foreign('IDnivel')
                ->references('IDnivel')
                ->on('niveles');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
