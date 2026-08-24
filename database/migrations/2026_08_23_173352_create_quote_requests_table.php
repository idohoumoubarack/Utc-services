<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('contact_phone');
            $table->string('company_size'); // 1-10, 11-50, 51-200, 200+
            $table->string('sector');
            $table->json('needs'); // ['Formation', 'Audit', 'Développement', ...]
            $table->string('budget')->nullable();
            $table->text('message')->nullable();
            $table->boolean('accept_terms')->default(false);

            // Suivi interne
            $table->string('status')->default('pending'); // pending, contacted, qualified, closed
            $table->text('admin_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
