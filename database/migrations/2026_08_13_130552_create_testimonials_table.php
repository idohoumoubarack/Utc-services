<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('author_name');
            $table->string('author_role'); // Ex: Parent d'élève, Étudiant, Entreprise partenaire
            $table->string('author_company')->nullable();
            $table->string('author_email')->nullable(); // Pour suivi interne
            $table->text('message');
            $table->unsignedTinyInteger('rating')->default(5); // 1 à 5 étoiles
            $table->string('photo')->nullable();
            $table->enum('source', ['website', 'google', 'facebook', 'email', 'event', 'autre'])
                  ->default('website');
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->date('testimonial_date')->nullable();
            $table->boolean('is_verified')->default(false); // Témoignage vérifié par l'équipe
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
