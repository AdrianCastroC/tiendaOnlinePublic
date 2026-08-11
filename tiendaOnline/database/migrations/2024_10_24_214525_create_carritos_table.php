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
        // Crear la tabla 'carritos'
        Schema::create('carritos', function (Blueprint $table) {
            
            $table->id('id_carrito'); // Columna 'id_carrito' como clave primaria con auto-incremento
            $table->unsignedBigInteger('fk_user_id'); // Llave foránea que referencia a 'usuarios'
            $table->timestamps(); // Columnas 'created_at' y 'updated_at' para el registro de fechas
            
            // Definir la relación con la tabla 'users'
            $table->foreign('fk_user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // Asegurarse de que un usuario solo tenga un carrito
            $table->unique('fk_user_id'); // Agregar restricción de unicidad
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        // Eliminar la tabla 'carritos' si existe
        Schema::dropIfExists('carritos');
    }
};
