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
        // Crear la tabla 'productos'
        Schema::create('productos', function (Blueprint $table) {
            
            $table->id('id_producto'); // Columna 'id_producto' como clave primaria con auto-incremento
            $table->string('nombre', 255); // Columna 'nombre' de tipo string (varchar) con un límite de 255 caracteres (no puede ser nulo)
            $table->unsignedBigInteger('fk_id_categoria')->nullable(); // Columna 'fk_id_categoria' como llave foránea para referenciar la categoría del producto (puede ser nulo)
            $table->decimal('precio', 10, 2); // Columna 'precio' de tipo decimal, con una precisión de 10 dígitos y 2 decimales
            $table->integer('stock'); // Columna 'stock' de tipo entero, cantidad disponible en stock (no puede ser nulo)
            $table->unsignedBigInteger('fk_id_promocion')->nullable(); // Columna 'id_promocion' como llave foránea para referenciar la promoción del producto (puede ser nulo)
            $table->string('img1')->nullable(); // Columna 'img1' de tipo string (varchar) que almacena la ruta de la imagen principal del producto (puede ser nulo)
            $table->string('img2')->nullable(); // Columna 'img2' de tipo string (varchar) que almacena la ruta de una imagen adicional del producto (puede ser nulo)
            $table->string('img3')->nullable(); // Columna 'img3' de tipo string (varchar) que almacena la ruta de una imagen adicional del producto (puede ser nulo)
            $table->string('img4')->nullable(); // Columna 'img4' de tipo string (varchar) que almacena la ruta de una imagen adicional del producto (puede ser nulo)
            $table->string('img5')->nullable(); // Columna 'img5' de tipo string (varchar) que almacena la ruta de una imagen adicional del producto (puede ser nulo)
            $table->timestamps(); // Columnas 'created_at' y 'updated_at'
            
            // Clave foránea que hace referencia a la tabla 'categorias', con acción 'set null' al eliminar la categoría
            $table->foreign('fk_id_categoria')
                  ->references('id_categoria')
                  ->on('categorias')
                  ->onDelete('set null');

            $table->foreign('fk_id_promocion')
                  ->references('id_promocion')
                  ->on('promociones')
                  ->onDelete('set null');
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        // Eliminar la tabla 'productos' si existe
        Schema::dropIfExists('productos');
    }
};

