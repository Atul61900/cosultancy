<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('destination_slug', 100)->nullable();
            $table->string('university_slug', 100)->nullable();
            $table->string('course_slug', 100)->nullable();
            $table->string('intake', 100)->nullable();
            $table->string('status', 30)->default('submitted')->index();
            $table->text('statement')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
