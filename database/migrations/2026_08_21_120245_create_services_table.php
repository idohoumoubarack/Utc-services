<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // Identité
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description');
            $table->text('long_description')->nullable();

            // Classification
            $table->string('category');
            $table->string('icon')->nullable();
            $table->string('color')->default('bg-blue-500');
            $table->string('image')->nullable();

            // Contenu structuré (JSON)
            $table->json('features')->nullable();
            $table->json('benefits')->nullable();
            $table->json('technologies')->nullable();
            $table->json('process_steps')->nullable();

            // Pricing
            $table->unsignedInteger('starting_price')->nullable();
            $table->string('pricing_unit')->nullable();
            $table->boolean('price_on_request')->default(false);

            // CTA
            $table->string('cta_label')->default('Demander un devis');
            $table->string('cta_url')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // Statut
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('category');
            $table->index('is_active');
            $table->index('is_featured');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
