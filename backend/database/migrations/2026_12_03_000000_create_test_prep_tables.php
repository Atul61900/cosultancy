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
        Schema::create('test_prep_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 255)->nullable();
            $table->string('hero_title', 255)->nullable();
            $table->string('hero_accent', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('hero_image', 500)->nullable();
            $table->string('intro_eyebrow', 255)->nullable();
            $table->text('intro')->nullable();
            $table->string('disclaimer_title', 255)->nullable();
            $table->text('disclaimer')->nullable();
            $table->string('cta_title', 255)->nullable();
            $table->text('cta_text')->nullable();
            $table->timestamps();
        });

        Schema::create('test_prep_exams', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 255)->unique();
            $table->string('name', 100);
            $table->string('article', 3)->default('a');
            $table->text('short')->nullable();
            $table->text('headline')->nullable();
            $table->string('image', 500)->nullable();
            $table->json('intro')->nullable();
            $table->json('stats')->nullable();
            $table->json('sections')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_prep_exams');
        Schema::dropIfExists('test_prep_settings');
    }
};
