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
        Schema::create('about_us_settings', function (Blueprint $table) {
            $table->id();
            $table->string('card1_title')->default('Benefits of Suboxone');
            $table->text('card1_content')->default('Suboxone helps reduce cravings, controls withdrawal symptoms, and supports long-term recovery. It allows patients to focus on rebuilding their lives with a lower risk of misuse.');
            $table->string('card2_title')->default('Effects of Suboxone');
            $table->text('card2_content')->default('Suboxone works by partially activating opioid receptors in the brain. This reduces withdrawal discomfort, lowers cravings, and creates a \'ceiling effect\' that prevents feeling high, making it safer than other opioids.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_us_settings');
    }
};
