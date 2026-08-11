<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Corre las migraciones
     */
    public function up(): void
    {
        // Crear la tabla 'lineas_carritos'
        Schema::create('lineas_carritos', function (Blueprint $table) {
            
            $table->id('id_linea_carrito'); // Columna 'id_linea_carrito' como clave primaria con auto-incremento
            $table->unsignedBigInteger('fk_id_carrito'); // Llave foránea que hace referencia a la tabla 'carritos'
            $table->unsignedBigInteger('fk_id_producto'); // Llaves foráneas que hace referencia a la tabla 'productos'
            $table->integer('cantidad'); // Columna 'cantidad' de tipo entero, no puede ser nulo
            $table->timestamps(); // Columnas 'created_at' y 'updated_at' para el registro de fechas

            // Claves foráneas y restricciones
            $table->foreign('fk_id_carrito')->references('id_carrito')->on('carritos')->onDelete('cascade');
            $table->foreign('fk_id_producto')->references('id_producto')->on('productos')->onDelete('cascade');
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        // Eliminar la tabla 'lineas_carritos' si existe
        Schema::dropIfExists('lineas_carritos');
    }
};

