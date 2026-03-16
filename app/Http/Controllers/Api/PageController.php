<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PageService;
use App\Traits\TransformsPages;
use Illuminate\Http\Request;

class PageController extends Controller
{
    use TransformsPages;

    public function __construct(private PageService $pageService)
    {
    }

    /**
     * Convertir les icônes Heroicon en noms simples pour le frontend
     * Maps heroicon-o-* format to simple icon names expected by frontend
     */
    private function convertHeroiconsToSimpleNames(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        $iconMap = [
            // Heroicon → Lucide simple name
            'heroicon-o-sun' => 'sun',
            'heroicon-o-battery-100' => 'battery',
            'heroicon-o-battery' => 'battery',
            'heroicon-o-home' => 'home',
            'heroicon-o-bolt' => 'zap',
            'heroicon-o-lightning-bolt' => 'zap',
            'heroicon-o-wrench-screwdriver' => 'wrench',
            'heroicon-o-wrench' => 'wrench',
            'heroicon-o-chart-bar' => 'bar-chart-2',
            'heroicon-o-leaf' => 'leaf',
            'heroicon-o-cog-6-tooth' => 'settings',
            'heroicon-o-check-circle' => 'check-circle',
            'heroicon-o-star' => 'star',
            'heroicon-o-shield-check' => 'shield',
            'heroicon-o-users' => 'users',
            'heroicon-o-globe-alt' => 'globe',
            'heroicon-o-document' => 'file-text',
            'heroicon-o-briefcase' => 'briefcase',
            'heroicon-o-phone' => 'phone',
            'heroicon-o-envelope' => 'mail',
            'heroicon-o-map-pin' => 'map-pin',
            'heroicon-o-clock' => 'clock',
            'heroicon-o-calendar' => 'calendar',
            'heroicon-o-arrow-down-tray' => 'download',
            'heroicon-o-arrow-top-right-on-square' => 'external-link',
            'heroicon-o-arrow-right' => 'arrow-right',
            'heroicon-o-plus' => 'plus',
            'heroicon-o-minus' => 'minus',
            'heroicon-o-magnifying-glass' => 'search',
            'heroicon-o-bell' => 'bell',
            'heroicon-o-heart' => 'heart',
            'heroicon-o-share' => 'share-2',
            'heroicon-o-trophy' => 'award',
            'heroicon-o-eye' => 'eye',
            'heroicon-o-target' => 'target',
            'heroicon-o-power' => 'power',
        ];

        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $value[$key] = $this->convertHeroiconsToSimpleNames($item);
            } elseif (is_string($item) && isset($iconMap[$item])) {
                // Convert heroicon name if it's in the icon field
                if (str_ends_with($key, '_icon') || $key === 'icon') {
                    $value[$key] = $iconMap[$item];
                }
            }
        }

        return $value;
    }

    /**
     * Récupérer toutes les pages
     */
    public function index()
    {
        $pages = $this->pageService
            ->getAllPages()
            ->map(fn ($page) => $this->transformPage($page))
            ->values();
        
        return response()->json([
            'success' => true,
            'data' => $pages
        ]);
    }

    /**
     * Récupérer une page par catégorie
     */
    public function getByCategory($category)
    {
        $page = $this->pageService->getByCategory($category);
        
        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page non trouvée'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $this->transformPage($page)
        ]);
    }

    /**
     * Récupérer le header et hero
     */
    public function getHeaderHero()
    {
        $page = $this->pageService->getByCategory('header_hero');
        
        return response()->json([
            'success' => true,
            'data' => $this->transformPage($page)
        ]);
    }

    /**
     * Récupérer la page d'accueil
     */
    public function getHome()
    {
        $page = $this->pageService->getByCategory('home');
        
        if (!$page) {
            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }

        $settings = $page->settings ?? [];
        
        // Normaliser les URLs des images
        $settings = $this->normalizeMediaInSettings($settings);
        
        // Convertir les icônes Heroicon en noms simples
        $settings = $this->convertHeroiconsToSimpleNames($settings);

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Récupérer la page "Qui sommes-nous"
     */
    public function getAbout()
    {
        $page = $this->pageService->getByCategory('about');
        
        if (!$page) {
            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }

        $settings = $page->settings ?? [];
        $settings = $this->normalizeMediaInSettings($settings);
        $settings = $this->convertHeroiconsToSimpleNames($settings);
        
        // Transformer about_cards en vision et mission pour le frontend
        if (isset($settings['about_cards']) && is_array($settings['about_cards'])) {
            $cards = $settings['about_cards'];
            if (count($cards) >= 1) {
                $settings['vision'] = $cards[0];
            }
            if (count($cards) >= 2) {
                $settings['mission'] = $cards[1];
            }
            
            // Convertir les tirets en sauts de ligne
            if (isset($settings['vision']['description'])) {
                $desc = $settings['vision']['description'];
                $desc = preg_replace('/^\s*-/', '<br/>-', $desc);
                $desc = preg_replace('/(\n)\s*-/', '$1<br/>-', $desc);
                $settings['vision']['description'] = $desc;
            }
            if (isset($settings['mission']['description'])) {
                $desc = $settings['mission']['description'];
                $desc = preg_replace('/^\s*-/', '<br/>-', $desc);
                $desc = preg_replace('/(\n)\s*-/', '$1<br/>-', $desc);
                $settings['mission']['description'] = $desc;
            }
        }
        
        // Ajouter une structure hero pour le composant frontend
        $settings['hero'] = [
            'title' => $settings['about_title'] ?? 'Qui sommes-nous',
            'subtitle' => $settings['about_content'] ?? '',
            'background_image' => $settings['about_background_image_url'] ?? 'https://images.pexels.com/photos/3962287/pexels-photo-3962287.jpeg?auto=compress&cs=tinysrgb&w=1920',
        ];

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Récupérer la page "Nos solutions"
     */
    public function getSolutions()
    {
        $page = $this->pageService->getByCategory('solutions');
        
        if (!$page) {
            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }

        $settings = $page->settings ?? [];
        $settings = $this->normalizeMediaInSettings($settings);
        $settings = $this->convertHeroiconsToSimpleNames($settings);
        
        // Ajouter une structure hero
        $settings['hero'] = [
            'title' => $settings['solutions_title'] ?? 'Nos Solutions',
            'subtitle' => 'Découvrez nos solutions innovantes en énergie solaire',
            'background_image' => $settings['solutions_background_image_url'] ?? 'https://images.pexels.com/photos/356036/pexels-photo-356036.jpeg?auto=compress&cs=tinysrgb&w=1920',
        ];
        
        // Renommer solution_cards → solutions pour le frontend
        if (isset($settings['solution_cards'])) {
            $settings['solutions'] = $settings['solution_cards'];
            
            // Convertir les tirets en sauts de ligne dans les descriptions
            foreach ($settings['solutions'] as &$solution) {
                if (isset($solution['description'])) {
                    $desc = $solution['description'];
                    // Replace dashes with <br/>-: handle start of string and after newlines
                    $desc = preg_replace('/^\s*-/', '<br/>-', $desc); // Start of string
                    $desc = preg_replace('/(\n)\s*-/', '$1<br/>-', $desc); // After newline
                    $solution['description'] = $desc;
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Récupérer la page "Nos projets"
     */
    public function getProjects()
    {
        $page = $this->pageService->getByCategory('projects');
        
        if (!$page) {
            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }

        $settings = $page->settings ?? [];
        $settings = $this->normalizeMediaInSettings($settings);
        $settings = $this->convertHeroiconsToSimpleNames($settings);
        
        // Ajouter une structure hero
        $settings['hero'] = [
            'title' => $settings['projects_title'] ?? 'Nos Projets',
            'subtitle' => 'Explorez nos réalisations et projets en énergie renouvelable',
            'background_image' => $settings['projects_background_image_url'] ?? 'https://images.pexels.com/photos/356036/pexels-photo-356036.jpeg?auto=compress&cs=tinysrgb&w=1920',
        ];
        
        // Renommer project_cards → projects pour le frontend
        if (isset($settings['project_cards'])) {
            $settings['projects'] = $settings['project_cards'];
            
            // Convertir les tirets en sauts de ligne dans les descriptions
            foreach ($settings['projects'] as &$project) {
                if (isset($project['description'])) {
                    $desc = $project['description'];
                    $desc = preg_replace('/^\s*-/', '<br/>-', $desc);
                    $desc = preg_replace('/(\n)\s*-/', '$1<br/>-', $desc);
                    $project['description'] = $desc;
                }
            }
        }
        
        // Renommer projects_stats → stats pour le frontend
        if (isset($settings['projects_stats'])) {
            $settings['stats'] = $settings['projects_stats'];
        }

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Récupérer la page "Actualités"
     */
    public function getNews()
    {
        $page = $this->pageService->getByCategory('news');
        
        if (!$page) {
            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }

        $settings = $page->settings ?? [];
        $settings = $this->normalizeMediaInSettings($settings);
        $settings = $this->convertHeroiconsToSimpleNames($settings);
        
        // Ajouter une structure hero
        $settings['hero'] = [
            'title' => $settings['news_title'] ?? 'Actualités',
            'subtitle' => 'Nos dernières actualités et projets',
            'background_image' => $settings['news_background_image_url'] ?? 'https://images.pexels.com/photos/356036/pexels-photo-356036.jpeg?auto=compress&cs=tinysrgb&w=1920',
        ];
        
        // Renommer news_items → articles pour le frontend
        if (isset($settings['news_items'])) {
            $settings['articles'] = $settings['news_items'];
            
            // Convertir les tirets en sauts de ligne
            foreach ($settings['articles'] as &$article) {
                if (isset($article['excerpt'])) {
                    $desc = $article['excerpt'];
                    $desc = preg_replace('/^\s*-/', '<br/>-', $desc);
                    $desc = preg_replace('/(\n)\s*-/', '$1<br/>-', $desc);
                    $article['excerpt'] = $desc;
                }
                if (isset($article['content'])) {
                    $desc = $article['content'];
                    $desc = preg_replace('/^\s*-/', '<br/>-', $desc);
                    $desc = preg_replace('/(\n)\s*-/', '$1<br/>-', $desc);
                    $article['content'] = $desc;
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Récupérer la page "Contact"
     */
    public function getContact()
    {
        $page = $this->pageService->getByCategory('contact');
        
        if (!$page) {
            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }

        $settings = $page->settings ?? [];
        $settings = $this->normalizeMediaInSettings($settings);
        $settings = $this->convertHeroiconsToSimpleNames($settings);

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Récupérer le footer
     */
    public function getFooter()
    {
        $page = $this->pageService->getByCategory('footer');
        
        if (!$page) {
            return response()->json([
                'success' => true,
                'data' => null
            ]);
        }

        $settings = $page->settings ?? [];
        $settings = $this->normalizeMediaInSettings($settings);
        $settings = $this->convertHeroiconsToSimpleNames($settings);

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Récupérer toutes les pages personnalisées
     */
    public function getCustomPages()
    {
        $pages = $this->pageService
            ->getCustomPages()
            ->map(function ($page) {
                $settings = $page->settings ?? [];
                $settings = $this->normalizeMediaInSettings($settings);
                return $this->convertHeroiconsToSimpleNames($settings);
            })
            ->values();
        
        return response()->json([
            'success' => true,
            'data' => $pages
        ]);
    }

    /**
     * Récupérer toutes les données pour une page complète
     */
    public function getFullPage(Request $request)
    {
        $pageCategory = $request->query('page', 'home');
        $pageData = $this->pageService->getFullPageData($pageCategory);
        
        return response()->json([
            'success' => true,
            'data' => [
                'header_hero' => $this->transformPage($pageData['header_hero']),
                'content' => $this->transformPage($pageData['content']),
                'footer' => $this->transformPage($pageData['footer']),
            ]
        ]);
    }
}