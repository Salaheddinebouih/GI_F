<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class CleanOldPagesSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les anciennes pages avec catégorie 'general' ou 'main'
        $deleted = Page::whereIn('category', ['general', 'main'])->delete();
        
        echo "✅ {$deleted} ancienne(s) page(s) supprimée(s) avec succès!\n";
    }
}
