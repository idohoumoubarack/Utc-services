<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Contenu long de l'article (supporte HTML/Markdown)
            $table->longText('content')->nullable()->after('excerpt');

            // Tags pour le SEO et le filtrage avancé
            $table->json('tags')->nullable()->after('content');

            // SEO
            $table->string('meta_title')->nullable()->after('tags');
            $table->text('meta_description')->nullable()->after('meta_title');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['content', 'tags', 'meta_title', 'meta_description']);
        });
    }
};
