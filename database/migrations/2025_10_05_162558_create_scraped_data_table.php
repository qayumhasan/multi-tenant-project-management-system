<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scraped_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('source_site'); // bbc.com, amazon.com, etc.
            $table->string('title');
            $table->text('url');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable(); // For Amazon products
            $table->string('currency', 3)->default('USD');
            $table->datetime('published_at')->nullable(); // For news articles
            $table->string('category')->nullable(); // news, product, etc.
            $table->json('metadata')->nullable(); // Additional structured data
            $table->string('status')->default('active'); // active, archived, deleted
            $table->timestamps();

            $table->index(['company_id', 'source_site']);
            $table->index(['source_site', 'status']);
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scraped_data');
    }
};
