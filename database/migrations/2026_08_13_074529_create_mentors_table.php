<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('role'); // Ex: CTO, Lead Developer, UX Designer
            $table->string('company')->nullable(); // Entreprise actuelle
            $table->text('bio');
            $table->enum('category', ['tech', 'business', 'design', 'marketing', 'legal', 'finance', 'autre'])
                  ->default('tech');
            $table->json('expertise')->nullable(); // Liste de compétences : ['React', 'Node.js', 'AWS']
            $table->string('photo')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->string('twitter')->nullable();
            $table->string('website')->nullable();
            $table->unsignedInteger('years_experience')->default(0);
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentors');
    }
};
