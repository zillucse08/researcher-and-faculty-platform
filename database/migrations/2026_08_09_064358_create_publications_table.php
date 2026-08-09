<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->string('publication_type');
            $table->string('title');
            $table->string('slug');
            $table->text('abstract')->nullable();

            $table->string('journal_name')->nullable();
            $table->string('conference_name')->nullable();
            $table->string('publisher')->nullable();

            $table->string('volume')->nullable();
            $table->string('issue')->nullable();
            $table->string('pages')->nullable();

            $table->date('publication_date')->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();

            $table->string('doi')->nullable();
            $table->text('citation_text')->nullable();

            $table->string('external_url')->nullable();
            $table->foreignId('pdf_media_id')->nullable()->constrained('media')->nullOnDelete();

            $table->string('status')->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();

            $table->timestamps();

            $table->unique(['person_id', 'slug']);
            $table->unique('doi');
            $table->index('publication_type');
            $table->index('publication_year');
            $table->index('status');
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
