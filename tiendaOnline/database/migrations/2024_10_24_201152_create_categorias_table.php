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
        // Crear la tabla 'categorias'
        Schema::create('categorias', function (Blueprint $table) {
            $table->id('id_categoria'); // Columna 'id_categoria' como clave primaria con auto-incremento
            $table->string('nombre', 100); // Columna 'nombre' de tipo string (varchar) con un límite de 100 caracteres
            $table->string('descripcion')->nullable();  // Campo para descripción de la categoría, permitiendo nulos
            $table->unsignedBigInteger('fk_id_categoria_padre')->nullable(); // Columna 'fk_id_categoria_padre' para una referencia a otra categoría (autorreferencial), permitiendo nulos
            $table->timestamps(); // Agrega las columnas 'created_at' y 'updated_at'
            
            // Clave foránea que hace referencia a la propia tabla 'categorias' (autorreferencial), con acción 'set null' al eliminar
            $table->foreign('fk_id_categoria_padre')
                  ->references('id_categoria')
                  ->on('categorias')
                  ->onDelete('set null');
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        // Eliminar la tabla 'categorias' si existe
        Schema::dropIfExists('categorias');
    }
};
