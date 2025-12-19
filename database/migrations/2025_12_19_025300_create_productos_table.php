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
    Schema::create('productos', function (Blueprint $table) {
        $table->id();                  // ID autoincremental
        $table->string('nombre');      // Nombre del producto
        $table->decimal('precio', 8, 2); // Precio con decimales
        $table->integer('stock');      // Cantidad disponible
        $table->timestamps();          // Fecha de creación y actualización
    });
}
// NOTA: php artisan migrate
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
