<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Template::create([
            'name' => 'Strona główna - Hero',
            'slug' => 'strona-glowna-hero',
            'description' => 'Szablon z dużym hero i sekcją CTA',
            'is_active' => true,
            'components' => [
                [
                    'id' => 'hero-1',
                    'type' => 'Hero',
                    'data' => [
                        'title' => 'Twój tytuł tutaj',
                        'subtitle' => 'Opisz swoją ofertę',
                        'buttonText' => 'Dowiedz się więcej',
                        'buttonLink' => '#',
                    ],
                ],
                [
                    'id' => 'cta-1',
                    'type' => 'CTA',
                    'data' => [
                        'title' => 'Gotowy do rozpoczęcia?',
                        'description' => 'Skontaktuj się z nami już dziś',
                        'buttonText' => 'Kontakt',
                        'buttonLink' => '/kontakt',
                    ],
                ],
            ],
        ]);

        Template::create([
            'name' => 'Strona usług',
            'slug' => 'strona-uslug',
            'description' => 'Szablon z sekcją features i CTA',
            'is_active' => true,
            'components' => [
                [
                    'id' => 'hero-simple-1',
                    'type' => 'HeroSimple',
                    'data' => [
                        'title' => 'Nasze usługi',
                        'description' => 'Profesjonalne rozwiązania dla Twojego biznesu',
                    ],
                ],
                [
                    'id' => 'features-1',
                    'type' => 'Features',
                    'data' => [
                        'title' => 'Co oferujemy',
                        'features' => [
                            [
                                'title' => 'Usługa 1',
                                'description' => 'Opis usługi',
                                'icon' => 'heroicon-o-check',
                            ],
                            [
                                'title' => 'Usługa 2',
                                'description' => 'Opis usługi',
                                'icon' => 'heroicon-o-check',
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        Template::create([
            'name' => 'Strona kontakt',
            'slug' => 'strona-kontakt',
            'description' => 'Prosty szablon strony kontaktowej',
            'is_active' => true,
            'components' => [
                [
                    'id' => 'section-1',
                    'type' => 'Section',
                    'data' => [
                        'title' => 'Skontaktuj się z nami',
                        'content' => 'Wypełnij formularz lub napisz do nas bezpośrednio.',
                    ],
                ],
            ],
        ]);
    }
}
