<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->string('tuition_fees', 255)->nullable()->after('quick_facts');
            $table->string('living_expenses', 255)->nullable()->after('tuition_fees');
            $table->text('language_requirements')->nullable()->after('living_expenses');
            $table->json('cities')->nullable()->after('language_requirements');
        });

        Schema::table('universities', function (Blueprint $table) {
            $table->string('tuition_fee', 255)->nullable()->after('programs');
        });
    }

    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn('tuition_fee');
        });

        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn(['tuition_fees', 'living_expenses', 'language_requirements', 'cities']);
        });
    }
};
