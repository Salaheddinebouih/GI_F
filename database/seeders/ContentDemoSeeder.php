<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\Project;
use App\Models\Solution;
use Illuminate\Database\Seeder;

class ContentDemoSeeder extends Seeder
{
    public function run(): void
    {
        Solution::updateOrCreate(
            ['slug' => 'installation-solaire-residentielle'],
            [
                'title' => 'Installation solaire résidentielle',
                'description' => 'Étude, installation et maintenance de solutions photovoltaïques pour maisons.',
                'icon' => 'heroicon-o-sun',
                'order' => 1,
                'is_active' => true,
            ]
        );

        Solution::updateOrCreate(
            ['slug' => 'solutions-industrielles'],
            [
                'title' => 'Solutions industrielles',
                'description' => 'Centrales solaires et optimisation énergétique pour entreprises.',
                'icon' => 'heroicon-o-building-office',
                'order' => 2,
                'is_active' => true,
            ]
        );

        Project::updateOrCreate(
            ['slug' => 'projet-solaire-casablanca'],
            [
                'title' => 'Projet solaire Casablanca',
                'description' => 'Installation d\'une centrale photovoltaïque pour site industriel.',
                'content' => 'Projet livré avec suivi de performance et maintenance préventive.',
                'client' => 'Client Industriel',
                'location' => 'Casablanca',
                'category' => 'Industriel',
                'image' => null,
                'gallery' => [],
                'completion_date' => now()->subMonths(6)->toDateString(),
                'order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        Project::updateOrCreate(
            ['slug' => 'projet-solaire-rabat'],
            [
                'title' => 'Projet solaire Rabat',
                'description' => 'Déploiement d\'une installation solaire tertiaire.',
                'content' => 'Optimisation des coûts énergétiques et réduction de l\'empreinte carbone.',
                'client' => 'Client Tertiaire',
                'location' => 'Rabat',
                'category' => 'Tertiaire',
                'image' => null,
                'gallery' => [],
                'completion_date' => now()->subMonths(3)->toDateString(),
                'order' => 2,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        News::updateOrCreate(
            ['slug' => 'lancement-nouvelle-offre-solaire'],
            [
                'title' => 'Lancement de notre nouvelle offre solaire',
                'excerpt' => 'Une offre conçue pour accélérer la transition énergétique.',
                'content' => 'Nous lançons une nouvelle offre de solutions solaires adaptée aux PME et grandes entreprises.',
                'image' => null,
                'category' => 'Corporate',
                'author' => 'GI Energy',
                'published_at' => now()->subWeeks(2),
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        News::updateOrCreate(
            ['slug' => 'retour-sur-projet-casablanca'],
            [
                'title' => 'Retour sur notre projet à Casablanca',
                'excerpt' => 'Focus sur les résultats énergétiques obtenus après mise en service.',
                'content' => 'Le projet a permis une baisse significative de la facture énergétique et des émissions CO2.',
                'image' => null,
                'category' => 'Projet',
                'author' => 'GI Energy',
                'published_at' => now()->subWeek(),
                'is_featured' => false,
                'is_active' => true,
            ]
        );
    }
}
