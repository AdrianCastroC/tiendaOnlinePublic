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
        // Crear la tabla 'pedidos'
        Schema::create('pedidos', function (Blueprint $table) {
            
            $table->id('id_pedido'); // Columna 'id_pedido' como clave primaria con auto-incremento
            $table->unsignedBigInteger('fk_user_id'); // Columna 'fk_id_usuario' como llave foránea hacia la tabla 'usuarios'
            $table->string('estado', 50); // Columna 'estado' para almacenar el estado del pedido
            $table->timestamps(); // Columnas 'created_at' y 'updated_at'
            
            // Definir las claves foráneas
            $table->foreign('fk_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        // Eliminar la tabla 'pedidos' si existe
        Schema::dropIfExists('pedidos');
    }
};
