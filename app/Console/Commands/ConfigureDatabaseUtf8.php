<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ConfigureDatabaseUtf8 extends Command
{
    protected $signature = 'db:utf8';
    protected $description = 'Configure la base de données en UTF-8mb4 pour les accents';

    public function handle()
    {
        $this->info('Configuration de la base de données en UTF-8mb4...');

        try {
            // Configure la table pages
            DB::statement('ALTER TABLE pages CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $this->info('✓ Table pages configurée en UTF-8mb4');

            // Configure la table contacts
            DB::statement('ALTER TABLE contacts CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $this->info('✓ Table contacts configurée en UTF-8mb4');

            // Toutes les autres tables
            $tables = DB::select('SHOW TABLES');
            $dbName = DB::getDatabaseName();
            
            foreach ($tables as $table) {
                $tableName = (array) $table;
                $tableName = reset($tableName);
                
                if (!in_array($tableName, ['pages', 'contacts'])) {
                    try {
                        DB::statement("ALTER TABLE {$tableName} CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                        $this->info("✓ Table {$tableName} configurée");
                    } catch (\Exception $e) {
                        $this->warn("⚠ Table {$tableName} déjà configurée ou erreur");
                    }
                }
            }

            $this->info("\n✅ Toutes les tables are now UTF-8mb4!");
            $this->info('Les accents et caractères spéciaux s\'afficheront correctement.');

        } catch (\Exception $e) {
            $this->error('Erreur: ' . $e->getMessage());
        }
    }
}
