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
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('country');
            $table->string('code', 10);
            $table->string('city');
            $table->string('university_type', 20);
            $table->string('image');
            $table->string('image_caption')->nullable();
            $table->longText('overview')->nullable();
            $table->json('levels')->nullable();
            $table->json('fields')->nullable();
            $table->json('programs')->nullable();
            $table->json('admission')->nullable();
            $table->string('location')->nullable();
            $table->json('gallery')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
};
