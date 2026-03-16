<?php
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectsTableSeeder extends Seeder {
    public function run() {
        $projects = [
            [
                'slug' => 'um6p',
                'name' => 'UM6P',
                'location' => 'Ben Guerir',
                'power' => '5 MW',
                'year' => '2023',
                'description' => "Installation d'une centrale solaire de 5 MW pour l'Université Mohammed VI Polytechnique.",
                'gallery' => json_encode([
                    "https://images.pexels.com/photos/4254168/pexels-photo-4254168.jpeg",
                    "https://images.pexels.com/photos/371900/pexels-photo-371900.jpeg"
                ]),
                'scope' => json_encode([
                    "Étude de faisabilité",
                    "Conception et dimensionnement",
                    "Fourniture d'équipements",
                    "Installation et mise en service",
                    "Formation du personnel"
                ]),
            ],
            [
                'slug' => 'casablanca-solar',
                'name' => 'Casablanca Solar',
                'location' => 'Casablanca',
                'power' => '2 MW',
                'year' => '2022',
                'description' => "Centrale solaire pour une usine à Casablanca.",
                'gallery' => json_encode([
                    "https://images.pexels.com/photos/340555/pexels-photo-340555.jpeg",
                    "https://images.pexels.com/photos/356036/pexels-photo-356036.jpeg"
                ]),
                'scope' => json_encode([
                    "Étude de site",
                    "Installation",
                    "Maintenance"
                ]),
            ]
        ];
        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
