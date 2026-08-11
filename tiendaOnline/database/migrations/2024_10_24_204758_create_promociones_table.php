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
        Schema::create('promociones', function (Blueprint $table) {
            $table->bigIncrements('id_promocion'); // ID único para la promoción
            $table->string('nombre', 100); // Nombre de la promoción
            $table->string('url_banner')->nullable(); // URL del banner (puede ser opcional)
            $table->decimal('valor', 8, 2); // Valor a aplicar al producto (porcentaje o monto)
            $table->boolean('activa')->default(false);
            $table->timestamps(); // Fechas de creación y actualización
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promociones');
    }
};
