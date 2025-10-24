<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('habit_berolahraga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('mulai')->nullable();
            $table->time('berakhir')->nullable();
            $table->string('olahraga')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status')->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('habit_berolahraga');
    }
};
