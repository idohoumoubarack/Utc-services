<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();

            // Identité
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('client_name')->nullable();
            $table->text('description'); // Courte description pour la carte
            $table->text('long_description')->nullable(); // Pour une future page détail

            // Classification
            $table->string('category'); // 'services', 'academy', 'shine'
            $table->json('tags')->nullable(); // ['Laravel', 'Tailwind', ...]
            $table->string('image')->nullable();

            // Résultats & Mise en avant
            $table->string('result')->nullable(); // ex: "+250% de ventes en ligne"
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Index pour les requêtes rapides
            $table->index('category');
            $table->index('is_active');
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
