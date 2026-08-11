<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonasTable extends Migration
{
    public function up()
    {
        Schema::create('personas', function (Blueprint $table) {
            $table->id('id_persona'); // Campo id
            $table->foreignId('fk_user_id')->constrained('users')->onDelete('cascade'); // Clave foránea a la tabla users
            $table->string('nombre'); // Nombre del usuario
            $table->string('primer_apellido')->nullable(); // Primer apellido
            $table->string('segundo_apellido')->nullable(); // Segundo apellido
            $table->string('dni')->unique()->nullable(); // DNI del usuario
            $table->string('telefono')->nullable(); // Teléfono del usuario

            // Dirección de envío
            $table->string('calle_envio')->nullable();
            $table->string('numero_envio')->nullable();
            $table->string('piso_envio')->nullable();
            $table->string('ciudad_envio')->nullable();
            $table->string('codigo_postal_envio')->nullable();
            $table->string('estado_envio')->nullable();
            $table->string('pais_envio')->nullable();

            // Dirección de facturación
            $table->string('calle_facturacion')->nullable();
            $table->string('numero_facturacion')->nullable();
            $table->string('piso_facturacion')->nullable();
            $table->string('ciudad_facturacion')->nullable();
            $table->string('codigo_postal_facturacion')->nullable();
            $table->string('estado_facturacion')->nullable();
            $table->string('pais_facturacion')->nullable();

            $table->timestamps(); // Timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('personas');
    }
}

