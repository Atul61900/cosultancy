<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('country', 100)->index();
            $table->string('study_level', 50)->index();
            $table->json('documents');
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();

            $table->unique(['country', 'study_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_requirements');
    }
};
