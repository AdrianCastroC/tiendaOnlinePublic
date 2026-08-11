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
        // Crear la tabla 'caracteristicas'
        Schema::create('caracteristicas', function (Blueprint $table) {
            
            $table->id('id_caracteristica'); // Columna 'id_caracteristica' como clave primaria con auto-incremento
            $table->unsignedBigInteger('fk_id_categoria')->nullable(); // Columna 'fk_id_categoria' como llave foránea hacia la tabla 'categorias'
            $table->string('nombre', 255); // Columna 'nombre' de tipo string (varchar) con un límite de 255 caracteres, no puede ser nulo
            $table->string('descripcion', 255)->nullable(); // Columna 'descripcion' de tipo string (varchar) con un límite de 255 caracteres, puede ser nulo
            $table->timestamps(); // Agrega las columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        // Eliminar la tabla 'caracteristicas' si existe
        Schema::dropIfExists('caracteristicas');
    }
};

