<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('habit_makan_sehat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('menu')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status')->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('habit_makan_sehat');
    }
};
