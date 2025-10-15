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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // Información general
            $table->string('site_name', 150)->default('The Web Code');
            $table->string('site_web')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();

            // Identidad visual
            $table->string('logo')->nullable(); // ruta storage/private
            $table->string('favicon')->nullable();
            $table->string('background_page')->nullable();
            $table->string('primary_color', 20)->nullable();
            $table->string('secondary_color', 20)->nullable();

            // SEO y metadatos
            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            // Redes sociales
            $table->string('linkedin')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('telegram')->nullable();

            // Scripts adicionales
            $table->longText('custom_head_script')->nullable();
            $table->longText('custom_body_script')->nullable();

            // Estado del sitio
            $table->boolean('is_maintenance')->default(false);
            $table->string('maintenance_message')->nullable();

            // Otros
            $table->string('locale', 10)->default('es');
            $table->string('copyright')->default('© The Web Code ' . date('Y'));

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
