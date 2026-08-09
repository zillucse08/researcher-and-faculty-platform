<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publication_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained('publications')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('authors')->cascadeOnDelete();
            $table->unsignedSmallInteger('author_order');
            $table->string('author_role')->nullable();
            $table->boolean('is_corresponding')->default(false);
            $table->timestamps();

            $table->unique(['publication_id', 'author_id']);
            $table->index(['publication_id', 'author_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_authors');
    }
};
