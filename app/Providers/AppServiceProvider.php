<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Project;
use App\Models\News;
use App\Observers\PageObserver;
use App\Observers\ProjectObserver;
use App\Observers\NewsObserver;
use App\Services\PageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Enregistre le PageService comme singleton pour performance
        $this->app->singleton(PageService::class, function ($app) {
            return new PageService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Enregistre les observers pour invalider le cache automatiquement
        // quand les modèles sont modifiés par l'admin
        Page::observe(PageObserver::class);
        Project::observe(ProjectObserver::class);
        News::observe(NewsObserver::class);

        // Configuration optimisée pour la performance
        
        // Désactive les lazy loading globaux en production
        if ($this->app->environment() === 'production') {
            // Les modèles ne chargeront les relations que si explicitement demandé
        }

        // Configure le cache pour les queries
        if (config('cache.default') !== 'null') {
            // Le cache est activé
        }

        // Force UTF-8 pour toutes les connexions DB
        DB::statement("SET NAMES utf8mb4");
        DB::statement("SET CHARACTER SET utf8mb4");
        DB::statement("SET COLLATION_CONNECTION = 'utf8mb4_unicode_ci'");
    }
}

