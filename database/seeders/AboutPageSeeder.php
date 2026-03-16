<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AboutPage;

class AboutPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutPage::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Qui sommes-nous',
                'content' => 'Pionnier de l\'énergie solaire au Maroc',
                'vision' => 'Devenir un acteur majeur de la transition énergétique en Afrique en développant des centrales solaires d\'envergure, en contribuant à l\'essor de l\'hydrogène vert et de la mobilité électrique, afin de réduire durablement l\'empreinte carbone du continent.',
                'vision_icon' => 'eye',
                'mission' => 'Fournir des solutions innovantes et durables en énergie solaire, mobilité électrique et efficacité énergétique, en déployant des infrastructures performantes et accessibles pour favoriser l\'adoption des énergies renouvelables et soutenir un développement durable en Afrique.',
                'mission_icon' => 'target',
                'image' => 'https://images.pexels.com/photos/371900/pexels-photo-371900.jpeg?auto=compress&cs=tinysrgb&w=1920',
                'is_active' => true,
            ]
        );
    }
}
