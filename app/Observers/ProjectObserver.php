<?php

namespace App\Observers;

use App\Models\Project;
use Illuminate\Support\Facades\Cache;

/**
 * Observer pour invalider le cache quand un projet est modifié
 * 
 * Cela garantit que les changements de l'admin apparaissent immédiatement
 * dans l'API sans attendre 24h l'expiration du cache.
 */
class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        $this->invalidateCache($project);
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        $this->invalidateCache($project);
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        $this->invalidateCache($project);
    }

    /**
     * Invalide les caches relatifs à ce projet
     */
    private function invalidateCache(Project $project): void
    {
        // Invalide le cache par slug
        Cache::forget("project:{$project->slug}");
        
        // Si tu as un endpoint pour lister tous les projets
        Cache::forget('projects:all');
        Cache::forget('projects:active');
    }
}
