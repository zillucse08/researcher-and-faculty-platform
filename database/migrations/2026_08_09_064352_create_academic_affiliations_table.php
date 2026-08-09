<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_affiliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->string('title');
            $table->string('organization');
            $table->string('department_or_unit')->nullable();
            $table->string('affiliation_type');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('website_url')->nullable();
            $table->timestamps();

            $table->index(['person_id', 'is_current']);
            $table->index(['person_id', 'is_primary']);
            $table->index('affiliation_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_affiliations');
    }
};
