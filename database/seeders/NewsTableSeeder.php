<?php
use Illuminate\Database\Seeder;
use App\Models\News;

class NewsTableSeeder extends Seeder {
    public function run() {
        $news = [
            [
                'slug' => 'family-taariji-energy-transfo',
                'title' => "La famille Taariji ouvre le capital d'Energy Transfo à un fonds d'investissement externe",
                'excerpt' => "Une étape majeure dans le développement du groupe...",
                'content' => "<p>La famille Taariji, actionnaire majoritaire...</p>",
                'category' => "Corporate",
                'author' => "Gi Energy",
                'published_at' => "2024-01-15 10:00:00",
                'read_time' => "5 min",
            ],
            [
                'slug' => 'solar-market-growth',
                'title' => "Le marché solaire marocain en forte croissance",
                'excerpt' => "Analyse des tendances du secteur solaire...",
                'content' => "<p>Le secteur solaire marocain connaît une expansion rapide...</p>",
                'category' => "Marché",
                'author' => "Gi Energy",
                'published_at' => "2024-02-10 09:30:00",
                'read_time' => "3 min",
            ]
        ];
        foreach ($news as $item) {
            News::create($item);
        }
    }
}
