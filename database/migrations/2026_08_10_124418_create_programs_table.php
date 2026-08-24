<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('description');
            $table->enum('category', ['formation', 'passerelle', 'camp'])->default('formation');
            $table->string('duration');
            $table->enum('level', ['debutant', 'intermediaire', 'avance'])->default('debutant');
            $table->enum('format', ['presentiel', 'hybride', 'en-ligne'])->default('presentiel');
            $table->string('age_range')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 10)->default('FCFA');
            $table->string('next_session')->nullable();
            $table->json('modules')->nullable();
            $table->json('outcomes')->nullable();
            $table->json('benefits')->nullable();
            $table->string('cover_image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
