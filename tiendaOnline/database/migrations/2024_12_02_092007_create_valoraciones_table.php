<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('valoraciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fk_id_producto');
            $table->unsignedBigInteger('fk_user_id');
            $table->tinyInteger('valoracion')->check('valoracion BETWEEN 1 AND 5'); // Valor entre 0 y 5
            $table->text('opinion')->nullable();
            $table->timestamps();
    
            // Relaciones
            $table->foreign('fk_id_producto')->references('id_producto')->on('productos')->onDelete('cascade');
            $table->foreign('fk_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('valoraciones');
    }
};
