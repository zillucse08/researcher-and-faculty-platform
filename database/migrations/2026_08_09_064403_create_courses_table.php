<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->string('course_code')->nullable();
            $table->string('title');
            $table->string('institution')->nullable();
            $table->string('department')->nullable();
            $table->string('academic_level')->nullable();
            $table->string('semester')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->text('description')->nullable();
            $table->string('resource_url')->nullable();
            $table->boolean('is_current')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['person_id', 'is_current']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
