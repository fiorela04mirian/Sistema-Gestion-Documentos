<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('productos', function (Blueprint $table) {
            if (!Schema::hasColumn('productos', 'documento')) {
                $table->string('documento')->nullable();
            }

            if (!Schema::hasColumn('productos', 'estado')) {
                $table->string('estado')->default('Pendiente');
            }

            if (!Schema::hasColumn('productos', 'destinatario')) {
                $table->string('destinatario')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('productos', function (Blueprint $table) {
            if (Schema::hasColumn('productos', 'documento')) {
                $table->dropColumn('documento');
            }

            if (Schema::hasColumn('productos', 'estado')) {
                $table->dropColumn('estado');
            }

            if (Schema::hasColumn('productos', 'destinatario')) {
                $table->dropColumn('destinatario');
            }
        });
    }


}
