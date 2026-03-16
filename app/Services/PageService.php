<?php

namespace App\Services;

use App\Models\Page;
use Illuminate\Support\Facades\Cache;

class PageService
{
    // Durée du cache en secondes (24 heures)
    private const CACHE_DURATION = 86400;

    /**
     * Récupère une page par catégorie avec cache
     */
    public function getByCategory(string $category): ?Page
    {
        $cacheKey = 'page:category:' . $category;

        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($category) {
            return Page::where('category', $category)->first();
        });
    }

    /**
     * Récupère toutes les pages avec cache
     */
    public function getAllPages()
    {
        return Cache::remember('pages:all', self::CACHE_DURATION, function () {
            return Page::select('id', 'category', 'settings', 'created_at', 'updated_at')->get();
        });
    }

    /**
     * Récupère les pages personnalisées (non-systèmes)
     */
    public function getCustomPages()
    {
        $systemCategories = [
            'header_hero', 'home', 'about', 'solutions',
            'projects', 'news', 'contact', 'footer'
        ];

        return Cache::remember('pages:custom', self::CACHE_DURATION, function () use ($systemCategories) {
            return Page::whereNotIn('category', $systemCategories)
                ->select('id', 'category', 'settings', 'created_at', 'updated_at')
                ->get();
        });
    }

    /**
     * Récupère les données pour une page complète (header + contenu + footer)
     * Optimisé avec une seule requête
     */
    public function getFullPageData(string $pageCategory): array
    {
        $cacheKey = 'page:full:' . $pageCategory;

        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($pageCategory) {
            // Récupère les 3 pages en une seule requête avec IN
            $pages = Page::whereIn('category', ['header_hero', $pageCategory, 'footer'])
                ->select('id', 'category', 'settings', 'created_at', 'updated_at')
                ->get()
                ->keyBy('category');

            return [
                'header_hero' => $pages->get('header_hero'),
                'content' => $pages->get($pageCategory),
                'footer' => $pages->get('footer'),
            ];
        });
    }

    /**
     * Invalide le cache pour une catégorie (à appeler lors de la modification)
     */
    public function invalidateCache(string $category = null): void
    {
        if ($category) {
            Cache::forget('page:category:' . $category);
            Cache::forget('page:full:' . $category);
        }

        // Invalide aussi les caches globaux
        Cache::forget('pages:all');
        Cache::forget('pages:custom');
    }
}
