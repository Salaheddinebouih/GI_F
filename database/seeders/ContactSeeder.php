<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'name' => 'Mohammed El Idrissi',
                'email' => 'mohammed.elidrissi@example.com',
                'phone' => '+212 6 12 34 56 78',
                'subject' => 'Demande de devis pour installation solaire',
                'message' => 'Bonjour, je souhaiterais obtenir un devis pour l\'installation de panneaux solaires sur ma maison de 150m². Merci de me contacter.',
                'is_read' => false,
                'created_at' => now()->subDays(1),
            ],
            [
                'name' => 'Fatima Zahra Benchekroun',
                'email' => 'fz.benchekroun@example.com',
                'phone' => '+212 6 23 45 67 89',
                'subject' => 'Information sur les systèmes de stockage',
                'message' => 'Je suis intéressée par vos solutions de stockage d\'énergie. Pourriez-vous m\'envoyer plus d\'informations ?',
                'is_read' => true,
                'replied_at' => now()->subHours(12),
                'created_at' => now()->subDays(2),
            ],
            [
                'name' => 'Youssef Alami',
                'email' => 'y.alami@entreprise.ma',
                'phone' => '+212 5 22 45 67 89',
                'subject' => 'Projet d\'installation pour entreprise',
                'message' => 'Notre entreprise souhaite passer à l\'énergie solaire. Nous avons un bâtiment industriel de 2000m². Pouvons-nous planifier une visite ?',
                'is_read' => true,
                'replied_at' => now()->subHours(6),
                'created_at' => now()->subDays(3),
            ],
            [
                'name' => 'Amina Tazi',
                'email' => 'amina.tazi@gmail.com',
                'phone' => '+212 6 34 56 78 90',
                'subject' => 'Maintenance système solaire existant',
                'message' => 'J\'ai un système solaire installé il y a 3 ans. J\'aimerais savoir si vous proposez des services de maintenance.',
                'is_read' => false,
                'created_at' => now()->subDays(4),
            ],
            [
                'name' => 'Karim Berrada',
                'email' => 'k.berrada@hotmail.com',
                'phone' => '+212 6 45 67 89 01',
                'subject' => 'Installation résidentielle à Casablanca',
                'message' => 'Bonjour, je recherche une solution complète pour ma villa à Casablanca. Pouvez-vous me proposer un rendez-vous ?',
                'is_read' => true,
                'created_at' => now()->subDays(5),
            ],
            [
                'name' => 'Nadia Alaoui',
                'email' => 'nadia.alaoui@outlook.com',
                'phone' => '+212 6 56 78 90 12',
                'subject' => 'Question sur la mobilité électrique',
                'message' => 'Je voudrais installer une borne de recharge pour véhicule électrique. Proposez-vous ce service ?',
                'is_read' => false,
                'created_at' => now()->subDays(6),
            ],
            [
                'name' => 'Omar Benjelloun',
                'email' => 'omar.benjelloun@societe.ma',
                'phone' => '+212 5 22 56 78 90',
                'subject' => 'Demande de partenariat',
                'message' => 'Notre société est spécialisée dans la construction. Nous aimerions discuter d\'un éventuel partenariat avec GiEnergy.',
                'is_read' => true,
                'replied_at' => now()->subDays(1),
                'created_at' => now()->subDays(7),
            ],
            [
                'name' => 'Sara Lahlou',
                'email' => 'sara.lahlou@gmail.com',
                'phone' => '+212 6 67 89 01 23',
                'subject' => 'Formation en énergie solaire',
                'message' => 'Proposez-vous des formations pour devenir installateur de panneaux solaires ?',
                'is_read' => false,
                'created_at' => now()->subDays(8),
            ],
            [
                'name' => 'Mehdi Chakir',
                'email' => 'mehdi.chakir@yahoo.fr',
                'phone' => '+212 6 78 90 12 34',
                'subject' => 'Installation pour hôtel',
                'message' => 'Nous gérons un hôtel à Marrakech et souhaitons réduire notre consommation énergétique. Quelles solutions proposez-vous ?',
                'is_read' => true,
                'created_at' => now()->subDays(9),
            ],
            [
                'name' => 'Laila Mansouri',
                'email' => 'laila.mansouri@example.com',
                'phone' => '+212 6 89 01 23 45',
                'subject' => 'Renseignements tarifs',
                'message' => 'Bonjour, pourriez-vous m\'envoyer votre grille tarifaire pour les installations résidentielles ? Merci.',
                'is_read' => false,
                'created_at' => now()->subDays(10),
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
