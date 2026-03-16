<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class SeparatePagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'category' => 'header_hero',
                'settings' => [
                    'header_logo' => null,
                    'header_menu' => [
                        ['title' => 'Accueil', 'url' => '/', 'target' => '_self'],
                        ['title' => 'Qui sommes-nous', 'url' => '/about', 'target' => '_self'],
                        ['title' => 'Solutions', 'url' => '/solutions', 'target' => '_self'],
                        ['title' => 'Projets', 'url' => '/projects', 'target' => '_self'],
                        ['title' => 'Actualités', 'url' => '/news', 'target' => '_self'],
                    ],
                    'header_phone' => '+212 809 899 589',
                    'header_button_text' => 'Contactez-nous',
                    'header_button_url' => '/contact',
                    'hero_background' => null,
                    'hero_subtitle' => 'SOLUTIONS ÉNERGIE SOLAIRE',
                    'hero_title' => 'THE SUN IS THE LIMIT',
                    'hero_description' => 'Solutions innovantes en énergie solaire pour un avenir durable',
                    'hero_button_primary_text' => 'Découvrir nos solutions',
                    'hero_button_primary_url' => '/nos-solutions',
                    'hero_button_secondary_text' => 'En savoir plus',
                    'hero_button_secondary_url' => '/qui-sommes-nous',
                ]
            ],
            [
                'category' => 'home',
                'settings' => [
                    'home_slides' => [],
                    'home_expertise_subtitle' => 'NOS EXPERTISES',
                    'home_expertise_title' => 'Solutions Complètes',
                    'home_expertise_description' => 'Une gamme complète de services pour votre transition énergétique',
                    'home_expertise_cards' => [],
                    'home_stats_background' => null,
                    'home_stats' => [],
                    'home_clients_subtitle' => 'ILS NOUS FONT CONFIANCE',
                    'home_clients_title' => 'Nos Clients',
                    'home_clients_logos' => [],
                ]
            ],
            [
                'category' => 'about',
                'settings' => [
                    'about_background_image' => null,
                    'about_title' => 'Qui sommes-nous ?',
                    'about_content' => 'GiEnergy est une entreprise spécialisée dans les solutions énergétiques innovantes.',
                    'about_cards' => [],
                ]
            ],
            [
                'category' => 'solutions',
                'settings' => [
                    'solutions_background_image' => null,
                    'solutions_title' => 'Nos Solutions',
                    'solutions_description' => 'Découvrez nos solutions énergétiques adaptées à vos besoins.',
                    'solution_cards' => [],
                    'solutions_footer_title' => '',
                    'solutions_footer_content' => '',
                    'solutions_button_text' => 'Contactez-nous',
                    'solutions_button_url' => '/contact',
                ]
            ],
            [
                'category' => 'projects',
                'settings' => [
                    'projects_background_image' => null,
                    'projects_title' => 'Nos Projets',
                    'projects_description' => 'Découvrez nos réalisations récentes.',
                    'project_cards' => [],
                    'projects_stats' => [],
                ]
            ],
            [
                'category' => 'news',
                'settings' => [
                    'news_background_image' => null,
                    'news_title' => 'Actualités',
                    'news_description' => 'Restez informé de nos dernières actualités.',
                    'news_featured_image' => null,
                    'news_featured_category' => 'Corporate',
                    'news_featured_title' => '',
                    'news_featured_description' => '',
                    'news_featured_date' => null,
                    'news_featured_reading_time' => '5 min',
                    'news_featured_button_text' => 'Lire la suite',
                    'news_featured_button_url' => '',
                    'news_all_title' => 'Toutes les actualités',
                    'news_items' => [],
                    'news_footer_background_color' => '#1a202c',
                    'news_footer_title' => 'Restez informé',
                    'news_footer_description' => 'Suivez-nous sur les réseaux sociaux pour ne rien manquer de nos actualités et de nos nouveaux projets',
                    'news_footer_button_text' => 'Contactez-nous',
                    'news_footer_button_url' => '/contact',
                ]
            ],
            [
                'category' => 'contact',
                'settings' => [
                    'contact_background_image' => null,
                    'contact_page_title' => 'Contact',
                    'contact_office_title' => 'Nos bureaux',
                    'contact_address' => 'Immeuble Promoffice, Sidi Maarouf, Casablanca, Maroc',
                    'contact_phone' => '+212 809 899 589',
                    'contact_email' => 'contact@gienergy.ma',
                    'contact_map_embed' => '',
                    'contact_form_title' => 'Envoyez-nous un message',
                    'contact_form_description' => 'Remplissez le formulaire ci-dessous pour nous contacter',
                    'contact_form_button_text' => 'Envoyer le message',
                ]
            ],
            [
                'category' => 'footer',
                'settings' => [
                    'footer_logo' => null,
                    'footer_description' => 'GiEnergy - Solutions énergétiques innovantes',
                    'footer_products_title' => 'Produits et services',
                    'footer_products_links' => [],
                    'footer_contact_title' => 'Contact et Support',
                    'footer_email' => 'contact@gienergy.ma',
                    'footer_phone' => '+212 5 22 94 94 94',
                    'footer_about_title' => 'À propos de nous',
                    'footer_about_links' => [],
                    'footer_press_title' => 'Presse et Média',
                    'footer_press_links' => [],
                    'footer_social' => [],
                    'footer_copyright' => '© 2026 Gi Energy. Tous droits réservés.',
                ]
            ],
        ];

        foreach ($pages as $pageData) {
            if (!Page::where('category', $pageData['category'])->exists()) {
                Page::create($pageData);
                echo "✅ Page '{$pageData['category']}' créée avec succès!\n";
            } else {
                echo "ℹ️  Page '{$pageData['category']}' déjà existante.\n";
            }
        }

        echo "\n✅ Toutes les pages ont été créées/vérifiées avec succès!\n";
    }
}
