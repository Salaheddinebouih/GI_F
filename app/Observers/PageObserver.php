<?php

namespace App\Observers;

use App\Models\Page;
use App\Services\PageService;
use Illuminate\Support\Facades\Cache;

/**
 * Observer pour invalider le cache quand une page est modifiée
 * 
 * Cela garantit que les changements de l'admin apparaissent immédiatement
 * dans l'API sans attendre 24h l'expiration du cache.
 */
class PageObserver
{
    public function __construct(private PageService $pageService)
    {
    }

    /**
     * Handle the Page "created" event.
     */
    public function created(Page $page): void
    {
        $this->invalidateAllCaches($page->category ?? null);
    }

    /**
     * Handle the Page "updated" event.
     */
    public function updated(Page $page): void
    {
        // Invalide le cache pour cette catégorie et les caches globaux
        $this->invalidateAllCaches($page->category);
    }

    /**
     * Handle the Page "deleted" event.
     */
    public function deleted(Page $page): void
    {
        $this->invalidateAllCaches($page->category);
    }

    /**
     * Handle the Page "restored" event.
     */
    public function restored(Page $page): void
    {
        $this->invalidateAllCaches($page->category);
    }

    /**
     * Invalide tous les caches liés à une page
     * ✅ Invalide aussi le cache du menu si c'est header_hero
     */
    private function invalidateAllCaches(string $category = null): void
    {
        if ($category) {
            // Invalider PageService caches
            $this->pageService->invalidateCache($category);

            // Invalider MenuController cache si c'est header_hero
            if ($category === 'header_hero') {
                Cache::forget('menu:header_hero');
            }
        } else {
            $this->pageService->invalidateCache();
        }
    }

    /**
     * Handle the Page "force deleted" event.
     */
    public function forceDeleted(Page $page): void
    {
        $this->invalidateAllCaches($page->category);
    }
}
