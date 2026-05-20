<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('onboarding_completed')->default(false);
            $table->string('grade')->nullable();
            $table->string('preferred_language')->nullable();
            $table->text('subject_interests')->nullable(); // stored as comma-separated or json
            $table->text('diagnosed_difficulties')->nullable();
            $table->string('learning_style')->nullable(); // VARK style
            $table->string('attention_span_preference')->nullable(); // short / long
            $table->string('tech_comfort')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'onboarding_completed',
                'grade',
                'preferred_language',
                'subject_interests',
                'diagnosed_difficulties',
                'learning_style',
                'attention_span_preference',
                'tech_comfort'
            ]);
        });
    }
};
