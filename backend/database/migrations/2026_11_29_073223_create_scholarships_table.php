<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('provider', 255);
            $table->string('country', 100)->index();
            $table->string('study_level', 50)->index();
            $table->string('subject', 100)->default('Any')->index();
            $table->unsignedTinyInteger('min_grade_percentage')->nullable();
            $table->text('eligibility');
            $table->text('benefits')->nullable();
            $table->string('application_deadline', 100)->nullable();
            $table->string('official_link', 500);
            $table->string('status', 20)->default('active')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
