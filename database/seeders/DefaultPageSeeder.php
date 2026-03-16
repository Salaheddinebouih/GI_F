<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class DefaultPageSeeder extends Seeder
{
    public function run(): void
    {
        // Créer la page principale si elle n'existe pas
        if (Page::count() === 0) {
            Page::create([
                'category' => 'general',
                'settings' => [
                    // Header
                    'header_menu' => [
                        ['title' => 'Accueil', 'url' => '/', 'target' => '_self'],
                        ['title' => 'Qui sommes-nous', 'url' => '/about', 'target' => '_self'],
                        ['title' => 'Solutions', 'url' => '/solutions', 'target' => '_self'],
                        ['title' => 'Projets', 'url' => '/projects', 'target' => '_self'],
                        ['title' => 'Actualités', 'url' => '/news', 'target' => '_self'],
                        ['title' => 'Contact', 'url' => '/contact', 'target' => '_self'],
                    ],
                    
                    // Hero
                    'hero_title' => 'Bienvenue chez GiEnergy',
                    'hero_subtitle' => 'Solutions énergétiques innovantes pour un avenir durable',
                    'hero_button_text' => 'Découvrir nos solutions',
                    'hero_button_url' => '/solutions',
                    
                    // Home
                    'home_title' => 'Notre expertise au service de votre énergie',
                    'home_description' => 'Spécialiste des solutions énergétiques durables et innovantes.',
                    
                    // About
                    'about_title' => 'Qui sommes-nous ?',
                    'about_content' => '<p>GiEnergy est une entreprise spécialisée dans les solutions énergétiques innovantes.</p>',
                    'about_values' => [
                        ['title' => 'Innovation', 'description' => 'Solutions innovantes et durables', 'icon' => 'heroicon-o-light-bulb'],
                        ['title' => 'Qualité', 'description' => 'Excellence et fiabilité', 'icon' => 'heroicon-o-star'],
                        ['title' => 'Durabilité', 'description' => 'Respect de l\'environnement', 'icon' => 'heroicon-o-leaf'],
                    ],
                    
                    // Solutions
                    'solutions_title' => 'Nos Solutions',
                    'solutions_description' => 'Découvrez nos solutions énergétiques adaptées à vos besoins.',
                    'solution_cards' => [],
                    
                    // Projects
                    'projects_title' => 'Nos Projets',
                    'projects_description' => 'Découvrez nos réalisations récentes.',
                    'project_cards' => [],
                    
                    // News
                    'news_title' => 'Actualités',
                    'news_description' => 'Restez informé de nos dernières actualités.',
                    'news_items' => [],
                    
                    // Footer
                    'footer_description' => 'GiEnergy - Solutions énergétiques innovantes',
                    'footer_address' => 'Adresse de l\'entreprise',
                    'footer_phone' => '+XXX XX XX XX XX',
                    'footer_email' => 'contact@gienergy.com',
                    'footer_hours' => 'Lun-Ven: 9h-18h',
                    'footer_links' => [
                        ['title' => 'Accueil', 'url' => '/'],
                        ['title' => 'À propos', 'url' => '/about'],
                        ['title' => 'Contact', 'url' => '/contact'],
                    ],
                    'footer_social' => [
                        ['platform' => 'linkedin', 'url' => 'https://linkedin.com'],
                        ['platform' => 'facebook', 'url' => 'https://facebook.com'],
                    ],
                    'copyright_text' => '© 2026 GiEnergy. Tous droits réservés.',
                ],
            ]);

            echo "✅ Page par défaut créée avec succès!\n";
        } else {
            echo "ℹ️  Page déjà existante, aucune action nécessaire.\n";
        }
    }
}
