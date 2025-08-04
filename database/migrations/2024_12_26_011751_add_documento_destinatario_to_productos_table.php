<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDocumentoDestinatarioToProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('productos', function (Blueprint $table) {
            // $table->string('documento')->nullable()->after('fecha_limite'); // COMENTAR ESTA LÍNEA
            $table->string('destinatario')->nullable()->after('fecha_limite');
        });
    }


    public function down()
    {
        Schema::table('productos', function (Blueprint $table) {
            // Verifica si las columnas existen antes de eliminarlas
            if (Schema::hasColumn('productos', 'documento')) {
                $table->dropColumn('documento');
            }

            if (Schema::hasColumn('productos', 'destinatario')) {
                $table->dropColumn('destinatario');
            }
        });
    }


}
