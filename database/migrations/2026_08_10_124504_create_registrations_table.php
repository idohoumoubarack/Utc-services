<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->enum('applicant_type', ['parent', 'self']);

            // Candidat
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');

            // Enfant (si parent)
            $table->string('child_first_name')->nullable();
            $table->string('child_last_name')->nullable();
            $table->date('child_birth_date')->nullable();
            $table->enum('child_gender', ['garcon', 'fille', 'autre'])->nullable();
            $table->string('child_school_level')->nullable();
            $table->enum('parent_relationship', ['pere', 'mere', 'tuteur', 'autre'])->nullable();

            // Programme
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('preferred_schedule')->nullable();
            $table->enum('experience_level', ['debutant', 'intermediaire', 'avance'])->default('debutant');

            // Motivation
            $table->text('motivation')->nullable();
            $table->string('how_did_you_hear')->nullable();

            // Santé
            $table->text('allergies')->nullable();
            $table->text('medical_notes')->nullable();

            // Statut admin
            $table->enum('status', ['pending', 'reviewing', 'accepted', 'rejected', 'waitlisted'])
                  ->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // Index pour les recherches fréquentes
            $table->index('status');
            $table->index('email');
            $table->index(['program_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
