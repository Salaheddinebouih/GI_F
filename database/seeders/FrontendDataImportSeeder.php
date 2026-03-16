<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class FrontendDataImportSeeder extends Seeder
{
    private $dataPath = 'C:\\Users\\SalaheddineBouih\\Documents\\pagees data\\';

    public function run(): void
    {
        $this->command->info('📥 Importation des données du frontend GI Energy...');

        // Charger tous les fichiers JSON
        $homeData = $this->loadJson('pageaccueil.json');
        $aboutData = $this->loadJson('qui sommes nous.json');
        $projectsData = $this->loadJson('pageprojects (1).json');
        $newsData = $this->loadJson('pageactualites (1).json');
        $contactData = $this->loadJson('pagecontact (1).json');
        $globalData = $this->loadJson('pageglobal (1).json');

        // Supprimer les anciennes données
        Page::truncate();

        // Créer la page principale
        $page = Page::create([
            'category' => 'main',
            'settings' => $this->buildSettings($homeData, $aboutData, $projectsData, $newsData, $contactData, $globalData),
        ]);

        $this->command->info('✅ Importation terminée avec succès !');
        $this->command->info("📄 Page créée avec l'ID : {$page->id}");
    }

    private function loadJson(string $filename): array
    {
        $filePath = $this->dataPath . $filename;
        
        if (!file_exists($filePath)) {
            $this->command->error("❌ Fichier non trouvé : {$filename}");
            return [];
        }

        $content = file_get_contents($filePath);
        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command->error("❌ Erreur JSON dans {$filename}: " . json_last_error_msg());
            return [];
        }

        $this->command->info("✓ Chargé: {$filename}");
        return $data;
    }

    private function buildSettings($homeData, $aboutData, $projectsData, $newsData, $contactData, $globalData): array
    {
        return [
            // ===== HEADER & HERO =====
            'header_logo' => $globalData['site_settings']['logo_url'] ?? null,
            'header_phone' => $globalData['site_settings']['phone'] ?? null,
            'header_button_text' => 'Contactez-nous',
            'header_button_url' => '/contact',
            'header_menu' => $this->formatMenuItems($globalData['menu_items'] ?? []),

            // Hero slides
            'hero_subtitle' => $homeData['hero_slides'][0]['subtitle'] ?? '',
            'hero_title' => strip_tags($homeData['hero_slides'][0]['title'] ?? ''),
            'hero_description' => $homeData['hero_slides'][0]['subtitle'] ?? '',
            'hero_button_1_text' => $homeData['hero_slides'][0]['cta_primary_text'] ?? '',
            'hero_button_1_url' => $homeData['hero_slides'][0]['cta_primary_link'] ?? '',
            'hero_button_2_text' => $homeData['hero_slides'][0]['cta_secondary_text'] ?? '',
            'hero_button_2_url' => $homeData['hero_slides'][0]['cta_secondary_link'] ?? '',

            // ===== ACCUEIL =====
            'home_slides' => $this->formatHomeSlides($homeData['hero_slides'] ?? []),
            
            // Section Nos Expertises
            'home_expertise_subtitle' => 'NOS EXPERTISES',
            'home_expertise_title' => 'Nos Solutions',
            'home_expertise_cards' => $this->formatExpertiseCards($homeData['services'] ?? []),

            // Section Statistiques
            'home_stats_background_image' => 'https://images.pexels.com/photos/371900/pexels-photo-371900.jpeg?auto=compress&cs=tinysrgb&w=1920',
            'home_stats_title' => 'Nos Réalisations en Chiffres',
            'home_stats' => $this->formatStats($homeData['stats'] ?? []),

            // Section Nos Clients
            'home_clients_subtitle' => 'ILS NOUS FONT CONFIANCE',
            'home_clients_title' => 'Nos Clients',
            'home_clients_logos' => $this->formatClients($homeData['clients'] ?? []),

            // ===== QUI SOMMES-NOUS =====
            'about_background_image' => $aboutData['hero_slides'][0]['background_image'] ?? '',
            'about_title' => 'Qui sommes-nous',
            'about_content' => "Gi Energy est un acteur majeur de l'énergie solaire au Maroc, pionnier dans le développement de solutions durables et innovantes.",
            'about_cards' => $this->formatAboutCards($aboutData),

            // ===== NOS SOLUTIONS =====
            'solutions_background_image' => 'https://images.pexels.com/photos/371900/pexels-photo-371900.jpeg?auto=compress&cs=tinysrgb&w=1920',
            'solutions_title' => 'Nos Solutions',
            'solutions_description' => 'Des solutions complètes en énergie solaire, mobilité électrique et efficacité énergétique.',
            'solution_cards' => $this->formatSolutionCards($homeData['services'] ?? []),
            'solutions_footer_title' => 'Prêt à passer au solaire ?',
            'solutions_footer_content' => 'Contactez-nous pour discuter de votre projet',
            'solutions_button_text' => 'Demander un devis',
            'solutions_button_url' => '/contact',

            // ===== NOS PROJETS =====
            'projects_background_image' => $projectsData['hero_slides'][0]['background_image'] ?? '',
            'projects_title' => 'Nos Projets',
            'projects_description' => 'Découvrez nos réalisations à travers le Maroc',
            'project_cards' => $this->formatProjectCards($projectsData['projects'] ?? []),
            'projects_stats_title' => 'Nos Réalisations',
            'projects_stats' => $this->formatStats($projectsData['stats'] ?? []),

            // ===== ACTUALITÉS =====
            'news_background_image' => $newsData['hero_slides'][0]['background_image'] ?? '',
            'news_title' => 'Actualités',
            'news_featured_title' => $this->getFeaturedArticle($newsData['articles'] ?? [])['title'] ?? '',
            'news_featured_excerpt' => $this->getFeaturedArticle($newsData['articles'] ?? [])['excerpt'] ?? '',
            'news_featured_image' => $this->getFeaturedArticle($newsData['articles'] ?? [])['image_url'] ?? '',
            'news_featured_category' => $this->getFeaturedArticle($newsData['articles'] ?? [])['category'] ?? '',
            'news_featured_date' => $this->getFeaturedArticle($newsData['articles'] ?? [])['published_at'] ?? '',
            'news_featured_read_time' => $this->getFeaturedArticle($newsData['articles'] ?? [])['read_time'] ?? '',
            'news_featured_button_text' => 'Lire l\'article',
            'news_featured_button_url' => '/actualites/' . ($this->getFeaturedArticle($newsData['articles'] ?? [])['slug'] ?? ''),
            'news_all_title' => 'Toutes les actualités',
            'news_items' => $this->formatNewsItems($newsData['articles'] ?? []),

            // ===== CONTACT =====
            'contact_background_image' => $contactData['hero_slides'][0]['background_image'] ?? '',
            'contact_title' => 'Contactez-nous',
            'contact_subtitle' => $contactData['hero_slides'][0]['subtitle'] ?? '',
            'contact_office_title' => 'Notre Bureau',
            'contact_address' => $contactData['contact_info']['address'] ?? $globalData['site_settings']['address'] ?? '',
            'contact_phone' => $contactData['contact_info']['phone'] ?? $globalData['site_settings']['phone'] ?? '',
            'contact_email' => $contactData['contact_info']['email'] ?? $globalData['site_settings']['email'] ?? '',
            'contact_hours' => $contactData['contact_info']['working_hours'] ?? 'Lun - Ven: 9h - 18h',
            'contact_map_url' => $contactData['contact_info']['map_embed_url'] ?? '',
            'contact_form_title' => $contactData['form_title'] ?? 'Envoyez-nous un message',
            'contact_form_subtitle' => $contactData['form_subtitle'] ?? 'Nous vous répondrons dans les plus brefs délais',
            'contact_form_button_text' => 'Envoyer le message',

            // ===== FOOTER =====
            'footer_logo' => $globalData['site_settings']['logo_url'] ?? null,
            'footer_description' => 'Gi Energy - Solutions innovantes en énergie solaire pour un avenir durable',
            
            // Produits et services
            'footer_products_title' => 'Produits et services',
            'footer_products_links' => [
                ['title' => 'Installation centrale solaire', 'url' => '/nos-solutions'],
                ['title' => 'Systèmes de stockage', 'url' => '/nos-solutions#stockage'],
                ['title' => 'Mobilité électrique', 'url' => '/nos-solutions#mobilite'],
                ['title' => 'Maintenance O&M', 'url' => '/nos-solutions#maintenance'],
            ],

            // Contact et Support
            'footer_contact_title' => 'Contact et Support',
            'footer_contact_email' => $globalData['site_settings']['email'] ?? '',
            'footer_contact_phone' => $globalData['site_settings']['phone'] ?? '',
            'footer_contact_address' => $globalData['site_settings']['address'] ?? '',

            // À propos
            'footer_about_title' => 'À propos',
            'footer_about_links' => [
                ['title' => 'Qui sommes-nous', 'url' => '/qui-sommes-nous'],
                ['title' => 'Nos projets', 'url' => '/nos-projets'],
                ['title' => 'Actualités', 'url' => '/actualites'],
                ['title' => 'Carrières', 'url' => '/carrieres'],
            ],

            // Presse et Média
            'footer_media_title' => 'Presse et Média',
            'footer_media_links' => [
                ['title' => 'Communiqués de presse', 'url' => '/presse'],
                ['title' => 'Dossier de presse', 'url' => '/presse/dossier'],
                ['title' => 'Contact presse', 'url' => '/contact-presse'],
            ],

            // Réseaux sociaux
            'footer_social_title' => 'Suivez-nous',
            'footer_social_links' => $this->formatSocialLinks($globalData['site_settings']['social_links'] ?? []),
        ];
    }

    private function formatMenuItems(array $items): array
    {
        return array_map(function ($item) {
            return [
                'title' => $item['name'] ?? '',
                'url' => $item['path'] ?? '',
                'target' => '_self',
            ];
        }, $items);
    }

    private function formatHomeSlides(array $slides): array
    {
        return array_map(function ($slide) {
            return [
                'background_image' => $slide['background_image'] ?? '',
                'subtitle' => $slide['subtitle'] ?? '',
                'title' => $slide['title'] ?? '',
                'description' => $slide['subtitle'] ?? '',
                'button_primary_text' => $slide['cta_primary_text'] ?? '',
                'button_primary_url' => $slide['cta_primary_link'] ?? '',
                'button_secondary_text' => $slide['cta_secondary_text'] ?? '',
                'button_secondary_url' => $slide['cta_secondary_link'] ?? '',
            ];
        }, $slides);
    }

    private function formatExpertiseCards(array $services): array
    {
        return array_map(function ($service) {
            return [
                'icon' => $this->mapIconName($service['icon'] ?? 'sun'),
                'title' => $service['title'] ?? '',
                'description' => $service['description'] ?? '',
            ];
        }, $services);
    }

    private function formatStats(array $stats): array
    {
        return array_map(function ($stat) {
            return [
                'number' => $stat['value'] ?? '0',
                'label' => $stat['label'] ?? '',
                'highlight' => $stat['suffix'] ?? '',
            ];
        }, $stats);
    }

    private function formatClients(array $clients): array
    {
        return array_map(function ($client) {
            return [
                'logo' => $client['logo_url'] ?? '',
                'name' => $client['name'] ?? '',
            ];
        }, $clients);
    }

    private function formatAboutCards(array $aboutData): array
    {
        $cards = [];
        
        if (!empty($aboutData['vision_title'])) {
            $cards[] = [
                'title' => $aboutData['vision_title'],
                'description' => $aboutData['vision_description'] ?? '',
            ];
        }

        if (!empty($aboutData['mission_title'])) {
            $cards[] = [
                'title' => $aboutData['mission_title'],
                'description' => $aboutData['mission_description'] ?? '',
            ];
        }

        // Ajouter une troisième carte "Nos Valeurs"
        $cards[] = [
            'title' => 'Nos Valeurs',
            'description' => 'Innovation, Excellence, Durabilité et Engagement envers nos clients et l\'environnement.',
        ];

        return $cards;
    }

    private function formatSolutionCards(array $services): array
    {
        return array_map(function ($service) {
            return [
                'image' => 'https://images.pexels.com/photos/371900/pexels-photo-371900.jpeg?auto=compress&cs=tinysrgb&w=800',
                'icon' => $this->mapIconName($service['icon'] ?? 'sun'),
                'title' => $service['title'] ?? '',
                'text' => $service['description'] ?? '',
                'description' => $service['description'] ?? '',
            ];
        }, $services);
    }

    private function formatProjectCards(array $projects): array
    {
        return array_map(function ($project) {
            return [
                'image' => $project['image_url'] ?? '',
                'title' => $project['name'] ?? '',
                'power' => $project['power'] ?? '',
                'location' => $project['location'] ?? '',
            ];
        }, $projects);
    }

    private function getFeaturedArticle(array $articles): array
    {
        foreach ($articles as $article) {
            if ($article['is_featured'] ?? false) {
                return $article;
            }
        }
        return $articles[0] ?? [];
    }

    private function formatNewsItems(array $articles): array
    {
        // Exclure l'article en vedette
        $items = array_filter($articles, function ($article) {
            return !($article['is_featured'] ?? false);
        });

        return array_map(function ($article) {
            return [
                'image' => $article['image_url'] ?? '',
                'category' => $article['category'] ?? '',
                'date' => $article['published_at'] ?? '',
                'read_time' => $article['read_time'] ?? '',
                'title' => $article['title'] ?? '',
                'excerpt' => $article['excerpt'] ?? '',
                'link' => '/actualites/' . ($article['slug'] ?? ''),
            ];
        }, array_values($items));
    }

    private function formatSocialLinks(array $links): array
    {
        $formatted = [];
        
        foreach ($links as $platform => $url) {
            $formatted[] = [
                'platform' => ucfirst($platform),
                'url' => $url,
            ];
        }

        return $formatted;
    }

    private function mapIconName(string $icon): string
    {
        $iconMap = [
            'sun' => 'heroicon-o-sun',
            'battery' => 'heroicon-o-battery-100',
            'home' => 'heroicon-o-home',
            'zap' => 'heroicon-o-bolt',
            'wrench' => 'heroicon-o-wrench-screwdriver',
            'lightning' => 'heroicon-o-bolt',
        ];

        return $iconMap[$icon] ?? 'heroicon-o-sun';
    }
}
