<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Corre las migraciones.
     */
    public function up(): void
    {
        // Crear la tabla de relación 'r_productos_caracteristicas'
        Schema::create('r_productos_caracteristicas', function (Blueprint $table) {
            
            $table->unsignedBigInteger('fk_id_producto'); // Llave foránea para el producto
            $table->unsignedBigInteger('fk_id_caracteristica'); // Llave foránea para la característica
            $table->string('valor', 255)->nullable(); // Valor específico de la característica para el producto
            $table->timestamps(); // Campos para el control de timestamps

            $table->primary(['fk_id_producto', 'fk_id_caracteristica']); // Clave primaria compuesta por ambas llaves foráneas
            
            // Definir las claves foráneas y las relaciones
            $table->foreign('fk_id_producto')
                  ->references('id_producto')
                  ->on('productos')
                  ->onDelete('cascade');

            $table->foreign('fk_id_caracteristica')
                  ->references('id_caracteristica')
                  ->on('caracteristicas')
                  ->onDelete('cascade');

        });
    }

    /**
     * Revierte las migraciones.
     */
    public function down(): void
    {
        // Eliminar la tabla 'r_productos_caracteristicas' si existe
        Schema::dropIfExists('r_productos_caracteristicas');
    }
};


