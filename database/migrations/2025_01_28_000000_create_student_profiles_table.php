<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('avatar')->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->string('hobby')->nullable();
            $table->string('dream')->nullable();
            $table->string('favorite_sport')->nullable();
            $table->string('favorite_food')->nullable();
            $table->string('favorite_fruit')->nullable();
            $table->string('favorite_subject')->nullable();
            $table->json('favorite_colors')->nullable();
            $table->text('uniqueness')->nullable();
            $table->time('sleep_time')->nullable();
            $table->time('wake_time')->nullable();
            $table->time('prayer_time_fajr')->nullable();
            $table->time('prayer_time_dhuhr')->nullable();
            $table->time('prayer_time_asr')->nullable();
            $table->time('prayer_time_maghrib')->nullable();
            $table->time('prayer_time_isha')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
