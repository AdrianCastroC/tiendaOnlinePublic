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
        Schema::create('lineas_pedidos', function (Blueprint $table) {
            
            $table->id('id_linea_pedido'); // Columna 'id_linea_pedido' como clave primaria con auto-incremento
            $table->unsignedBigInteger('fk_id_pedido'); // Llaves foráneas para las tablas 'pedidos' y 'productos'
            $table->unsignedBigInteger('fk_id_producto'); // Llaves foráneas para las tablas 'pedidos' y 'productos'
            $table->integer('cantidad')->notNull(); // Columna 'cantidad' para la cantidad de productos en la línea de pedido
            $table->decimal('precioUnitario', 10, 2)->notNull(); // Columna 'precioUnitario' para el precio unitario del producto
            $table->string('estado')->default('Pendiente'); // Columna 'estado' para el estado de la línea de pedido
            $table->timestamps(); // Columnas 'created_at' y 'updated_at'

            // Definición de llaves foráneas
            $table->foreign('fk_id_pedido')->references('id_pedido')->on('pedidos')->onDelete('cascade');
            $table->foreign('fk_id_producto')->references('id_producto')->on('productos')->onDelete('cascade');
        });
    }

    /**
     * Revierte las migraciones
     */
    public function down(): void
    {
        Schema::dropIfExists('lineas_pedidos');
    }
};
