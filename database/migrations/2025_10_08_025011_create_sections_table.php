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
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique(); // Ej: 'services', 'portfolio'
            $table->string('title', 150); // Ej: "Nuestros Servicios"
            $table->text('description')->nullable(); // Subtítulo o texto descriptivo
            $table->string('menu_label', 100)->nullable(); // Texto en el navbar
            $table->integer('order')->default(0); // Orden de aparición
            $table->boolean('enabled')->default(true); // Sección visible o no
            $table->boolean('show_in_navbar')->default(true); // Mostrar en menú superior
            $table->string('background_image')->nullable(); // Imagen de fondo opcional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
