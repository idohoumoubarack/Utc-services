<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incubation_applications', function (Blueprint $table) {
            $table->id();

            // Référence unique (ex: SHINE-2026-X9K2M4)
            $table->string('reference')->unique();

            // Étape 1 : Fondateur
            $table->string('founder_name');
            $table->string('founder_email');
            $table->string('founder_phone');
            $table->string('status'); // student, graduate, professional, other
            $table->string('team_size'); // solo, 2-3, 4+

            // Étape 2 : Projet
            $table->string('project_name');
            $table->string('sector'); // fintech, edtech, agritech, ecommerce, health, services, other
            $table->text('problem');
            $table->text('solution');

            // Étape 3 : Stade
            $table->string('stage'); // idea, prototype, launched
            $table->text('traction')->nullable();
            $table->json('needs'); // ['Mentorat', 'Financement', ...]

            // Étape 4 : Upload
            $table->string('pitch_deck_path')->nullable();
            $table->string('pitch_deck_name')->nullable();
            $table->boolean('accept_terms')->default(false);
            $table->timestamp('terms_accepted_at')->nullable();

            // Traitement admin
            $table->string('status_admin')->default('pending'); // pending, reviewing, interview, accepted, rejected
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index pour les filtres admin
            $table->index('status_admin');
            $table->index('sector');
            $table->index('stage');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incubation_applications');
    }
};
