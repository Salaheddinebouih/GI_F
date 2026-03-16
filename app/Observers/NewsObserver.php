<?php

namespace App\Observers;

use App\Models\News;
use Illuminate\Support\Facades\Cache;

/**
 * Observer pour invalider le cache quand un article/actualité est modifié
 * 
 * Cela garantit que les changements de l'admin apparaissent immédiatement
 * dans l'API sans attendre 24h l'expiration du cache.
 */
class NewsObserver
{
    /**
     * Handle the News "created" event.
     */
    public function created(News $news): void
    {
        $this->invalidateCache($news);
    }

    /**
     * Handle the News "updated" event.
     */
    public function updated(News $news): void
    {
        $this->invalidateCache($news);
    }

    /**
     * Handle the News "deleted" event.
     */
    public function deleted(News $news): void
    {
        $this->invalidateCache($news);
    }

    /**
     * Invalide les caches relatifs à cet article
     */
    private function invalidateCache(News $news): void
    {
        // Invalide le cache par slug
        Cache::forget("article:{$news->slug}");
        
        // Si tu as un endpoint pour lister tous les articles
        Cache::forget('news:all');
        Cache::forget('news:active');
    }
}
