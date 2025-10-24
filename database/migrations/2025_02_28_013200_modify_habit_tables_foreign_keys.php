<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop existing tables
        Schema::dropIfExists('habit_berolahraga');
        Schema::dropIfExists('habit_membaca');
        Schema::dropIfExists('habit_makan_sehat');

        // Recreate habit_berolahraga table
        Schema::create('habit_berolahraga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('mulai')->nullable();
            $table->time('berakhir')->nullable();
            $table->string('olahraga')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status')->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tanggal']);
        });

        // Recreate habit_membaca table
        Schema::create('habit_membaca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('buku')->nullable();
            $table->text('informasi')->nullable();
            $table->string('status')->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tanggal']);
        });

        // Recreate habit_makan_sehat table
        Schema::create('habit_makan_sehat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('menu')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status')->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('habit_berolahraga');
        Schema::dropIfExists('habit_membaca');
        Schema::dropIfExists('habit_makan_sehat');
    }
};
