<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Section;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Inicializar variables por defecto
        $settings = null;
        $sections = collect();

        // Solo intentar cargar datos si las tablas existen
        if (Schema::hasTable('settings')) {
            $settings = Setting::latest('id')->first();
        }

        if (Schema::hasTable('sections')) {
            $sections = Section::orderBy('order', 'asc')->get();
        }

        // Compartir variables globales con todas las vistas
        view()->share([
            'settings' => $settings,
            'sections' => $sections,
        ]);
    }
}
