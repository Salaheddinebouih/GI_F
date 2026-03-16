<?php
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuTableSeeder extends Seeder {
    public function run() {
        $menu = [
            ['name' => 'Accueil', 'path' => '/', 'order' => 1, 'is_active' => true],
            ['name' => 'Qui sommes-nous', 'path' => '/qui-sommes-nous', 'order' => 2, 'is_active' => true],
            ['name' => 'Nos solutions', 'path' => '/nos-solutions', 'order' => 3, 'is_active' => true],
            ['name' => 'Nos projets', 'path' => '/nos-projets', 'order' => 4, 'is_active' => true],
            ['name' => 'Actualités', 'path' => '/actualites', 'order' => 5, 'is_active' => true],
            ['name' => 'Contact', 'path' => '/contact', 'order' => 6, 'is_active' => true],
        ];
        foreach ($menu as $item) {
            Menu::create($item);
        }
    }
}
