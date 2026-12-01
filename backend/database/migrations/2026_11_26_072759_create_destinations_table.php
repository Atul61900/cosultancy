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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('country_code', 10);
            $table->string('region', 40)->index();
            $table->string('tagline');
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->string('image');
            $table->string('hero_image');
            $table->string('image_alt');
            $table->json('fields')->nullable();
            $table->json('intro')->nullable();
            $table->json('why')->nullable();
            $table->json('admission')->nullable();
            $table->json('student_life')->nullable();
            $table->json('quick_facts')->nullable();
            $table->json('faqs')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
