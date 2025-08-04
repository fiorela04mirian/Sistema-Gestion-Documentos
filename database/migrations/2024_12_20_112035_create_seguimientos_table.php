<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSeguimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seguimientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('documento_id');
            $table->unsignedBigInteger('enviado_por');
            $table->unsignedBigInteger('recibido_por');
            $table->timestamp('fecha_envio')->useCurrent();
            $table->string('estado')->default('Pendiente');
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('respuesta_id')->nullable(); // Documento de respuesta relacionado
            $table->timestamps();

            //$table->foreign('documento_id')->references('id')->on('documentos')->onDelete('cascade');
            $table->foreign('enviado_por')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('recibido_por')->references('id')->on('users')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seguimientos');
    }
}
