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
        // Crear la tabla 'imagenes_productos'
        Schema::create('imagenes_productos', function (Blueprint $table) {
            
            $table->id('id_imagen'); // Columna 'id_imagen' como clave primaria con auto-incremento
            $table->unsignedBigInteger('fk_id_producto')->nullable(); // Columna 'fk_id_producto' para la llave foránea que referencia al producto
            $table->string('guid', 36)->unique(); // Columna 'guid' de tipo VARCHAR con un límite de 36 caracteres, debe ser único
            $table->boolean('es_portada')->default(false); // Columna 'es_portada' de tipo BOOLEAN, por defecto es FALSE
            $table->timestamp('fecha_creacion')->default(DB::raw('CURRENT_TIMESTAMP')); // Columna 'fecha_creacion' para la fecha de creación, con valor por defecto actual

            // Clave foránea que hace referencia a la tabla 'productos', se eliminará en cascada
            $table->foreign('fk_id_producto')
                  ->references('id_producto')
                  ->on('productos')
                  ->onDelete('cascade');
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        // Eliminar la tabla 'imagenes_productos' si existe
        Schema::dropIfExists('imagenes_productos');
    }
};
