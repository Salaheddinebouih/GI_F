<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('phone')->nullable();
                $table->string('subject')->nullable();
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamp('replied_at')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'name')) {
                $table->string('name')->after('id');
            }

            if (!Schema::hasColumn('contacts', 'email')) {
                $table->string('email')->after('name');
            }

            if (!Schema::hasColumn('contacts', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }

            if (!Schema::hasColumn('contacts', 'subject')) {
                $table->string('subject')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('contacts', 'message')) {
                $table->text('message')->after('subject');
            }

            if (!Schema::hasColumn('contacts', 'is_read')) {
                $table->boolean('is_read')->default(false)->after('message');
            }

            if (!Schema::hasColumn('contacts', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('is_read');
            }

            if (!Schema::hasColumn('contacts', 'created_at') || !Schema::hasColumn('contacts', 'updated_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        // No-op to avoid data loss on rollback for existing databases.
    }
};
