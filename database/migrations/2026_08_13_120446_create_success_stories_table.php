<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('success_stories', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('promo_year'); // Ex: "2023", "Promotion 2022"
            $table->string('program_completed'); // Ex: "Développement Web Fullstack"
            $table->string('current_role'); // Ex: "Développeur Frontend chez Orange"
            $table->string('current_company')->nullable();
            $table->text('story'); // Le récit de leur parcours
            $table->string('photo')->nullable();
            $table->string('linkedin')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('success_stories');
    }
};
