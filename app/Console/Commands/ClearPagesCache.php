<?php

namespace App\Console\Commands;

use App\Services\PageService;
use Illuminate\Console\Command;

class ClearPagesCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-pages {category? : Catégorie optionnelle à vider}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Invalide le cache des pages (tous ou par catégorie)';

    /**
     * Execute the console command.
     */
    public function handle(PageService $pageService): int
    {
        $category = $this->argument('category');

        if ($category) {
            $pageService->invalidateCache($category);
            $this->info("✅ Cache invalide pour la catégorie: {$category}");
        } else {
            $pageService->invalidateCache();
            $this->info('✅ Cache des pages complètement vidé');
        }

        return Command::SUCCESS;
    }
}
