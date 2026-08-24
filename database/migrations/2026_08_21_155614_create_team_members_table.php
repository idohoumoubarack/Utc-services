<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();

            // Identité
            $table->string('name');
            $table->string('role'); // ex: "Directeur Technique"
            $table->string('category')->default('general'); // ex: 'direction', 'tech', 'academy', 'marketing'

            // Contenu
            $table->text('bio')->nullable(); // Pour une future page détail ou modal
            $table->string('image')->nullable();

            // Réseaux sociaux (Optionnels mais recommandés pour le B2B)
            $table->string('linkedin_url')->nullable();
            $table->string('twitter_url')->nullable();

            // Statut
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('is_active');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
