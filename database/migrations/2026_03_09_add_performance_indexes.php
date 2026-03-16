<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Index pour la table contacts (améliore les recherches et les tris)
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasIndex('contacts', 'contacts_is_read_index')) {
                $table->index('is_read');
            }
            if (!Schema::hasIndex('contacts', 'contacts_created_at_index')) {
                $table->index('created_at');
            }
            if (!Schema::hasIndex('contacts', 'contacts_email_index')) {
                $table->index('email');
            }
        });

        // Index pour la table pages (améliore les requêtes de catégorie)
        Schema::table('pages', function (Blueprint $table) {
            if (!Schema::hasIndex('pages', 'pages_category_index')) {
                $table->index('category');
            }
            if (!Schema::hasIndex('pages', 'pages_updated_at_index')) {
                $table->index('updated_at');
            }
        });

        // Index pour la table users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasIndex('users', 'users_email_index')) {
                $table->index('email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprime les index
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropIndexIfExists('contacts_is_read_index');
            $table->dropIndexIfExists('contacts_created_at_index');
            $table->dropIndexIfExists('contacts_email_index');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndexIfExists('pages_category_index');
            $table->dropIndexIfExists('pages_updated_at_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndexIfExists('users_email_index');
        });
    }
};
