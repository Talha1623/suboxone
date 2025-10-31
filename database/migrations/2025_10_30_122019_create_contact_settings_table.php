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
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->text('address')->default('12771 kenwood lane Second floor suite 36 Fort Myers 33907');
            $table->string('email')->default('info@suboxonedoctorfl.com');
            $table->string('phone')->default('239-748-1020');
            $table->text('hours')->default('Monday - Friday: 9AM - 6PM<br>Saturday: 10AM - 4PM');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
