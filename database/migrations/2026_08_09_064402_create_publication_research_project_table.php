<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publication_research_project', function (Blueprint $table) {
            $table->foreignId('publication_id')->constrained('publications')->cascadeOnDelete();
            $table->foreignId('research_project_id')->constrained('research_projects')->cascadeOnDelete();

            $table->primary(['publication_id', 'research_project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_research_project');
    }
};
