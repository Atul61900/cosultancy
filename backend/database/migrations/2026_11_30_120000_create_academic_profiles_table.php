<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Academic requirements are stored separately from the users table so the
     * existing student accounts (and their data) stay untouched. One profile per
     * student.
     */
    public function up(): void
    {
        Schema::create('academic_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // Academic background
            $table->string('education_level', 50)->nullable()->index();
            $table->string('institution_name', 255)->nullable();
            $table->string('course_major', 255)->nullable();
            $table->decimal('see_gpa', 5, 2)->nullable();
            $table->decimal('plus_two_gpa', 5, 2)->nullable();
            $table->decimal('bachelor_gpa', 5, 2)->nullable();
            $table->decimal('masters_gpa', 5, 2)->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->unsignedSmallInteger('academic_backlogs')->nullable();
            $table->unsignedSmallInteger('study_gap_years')->nullable();

            // English language proficiency
            $table->string('english_test_status', 20)->nullable()->index();
            $table->string('english_test', 20)->nullable()->index();
            $table->date('english_test_date')->nullable();
            $table->decimal('ielts_overall', 3, 1)->nullable();
            $table->decimal('ielts_listening', 3, 1)->nullable();
            $table->decimal('ielts_reading', 3, 1)->nullable();
            $table->decimal('ielts_writing', 3, 1)->nullable();
            $table->decimal('ielts_speaking', 3, 1)->nullable();
            $table->unsignedSmallInteger('pte_score')->nullable();
            $table->unsignedSmallInteger('toefl_score')->nullable();
            $table->unsignedSmallInteger('duolingo_score')->nullable();

            // Study preferences
            $table->string('preferred_country', 100)->nullable()->index();
            $table->string('preferred_university', 150)->nullable();
            $table->string('preferred_course', 150)->nullable();
            $table->string('desired_degree_level', 50)->nullable();
            $table->string('preferred_intake', 50)->nullable();
            $table->string('preferred_city', 100)->nullable();
            $table->string('tuition_budget', 100)->nullable();

            // Financial background (optional)
            $table->string('annual_budget', 100)->nullable();
            $table->string('financial_sponsor', 100)->nullable();
            $table->string('sponsor_relationship', 100)->nullable();
            $table->string('scholarship_required', 20)->nullable();

            // Review workflow
            $table->string('status', 30)->default('pending_review')->index();
            $table->text('internal_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_profiles');
    }
};
