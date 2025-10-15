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
        Schema::create('trayectories', function (Blueprint $table) {
            $table->id();
            $table->string('year')->nullable();         // Ej: "2009-2011", "March 2011"
            $table->string('title');                   // Ej: "Our Humble Beginnings"
            $table->text('description')->nullable();   // Texto de la historia
            $table->integer('order')->default(0);      // Orden de aparición   
            $table->string('image')->nullable();       // Ruta imagen (about/1.jpg)
            $table->boolean('inverted')->default(false); // Para alternar izquierda/derecha
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trayectories');
    }
};
