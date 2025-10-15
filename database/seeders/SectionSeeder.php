<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    /**
     * Ejecuta la semilla de la tabla sections.
     */
    public function run(): void
    {
        $sections = [
            [
                'slug' => 'services',
                'title' => 'Nuestros Servicios',
                'description' => 'Lo que ofrecemos con excelencia',
                'menu_label' => 'Servicios',
                'order' => 1,
                'enabled' => true,
                'show_in_navbar' => true,
                'background_image' => null,
            ],
            [
                'slug' => 'portfolio',
                'title' => 'Portafolio',
                'description' => 'Algunos de nuestros proyectos destacados',
                'menu_label' => 'Portafolio',
                'order' => 2,
                'enabled' => true,
                'show_in_navbar' => true,
                'background_image' => null,
            ],
            [
                'slug' => 'about',
                'title' => 'Sobre Nosotros',
                'description' => 'Conoce nuestra historia y valores',
                'menu_label' => 'Nosotros',
                'order' => 3,
                'enabled' => true,
                'show_in_navbar' => true,
                'background_image' => null,
            ],
            [
                'slug' => 'team',
                'title' => 'Nuestro Equipo',
                'description' => 'Las personas detrás del éxito',
                'menu_label' => 'Equipo',
                'order' => 4,
                'enabled' => true,
                'show_in_navbar' => true,
                'background_image' => null,
            ],
            [
                'slug' => 'contact',
                'title' => 'Contáctanos',
                'description' => 'Estamos aquí para ayudarte',
                'menu_label' => 'Contacto',
                'order' => 5,
                'enabled' => true,
                'show_in_navbar' => true,
                'background_image' => null,
            ],
                        [
                'slug' => 'clients',
                'title' => 'Clientes',
                'description' => 'Nuestros clientes satisfechos',
                'menu_label' => 'Clientes',
                'order' => 6,
                'enabled' => true,
                'show_in_navbar' => false,
                'background_image' => null,
            ],
        ];

        foreach ($sections as $data) {
            Section::updateOrCreate(
                ['slug' => $data['slug']], // Identificador fijo
                $data
            );
        }
    }
}
