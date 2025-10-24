<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bangun_pagi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('waktu')->nullable();
            $table->string('keterangan')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Unique constraint to prevent duplicate entries for the same date and student
            $table->unique(['student_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bangun_pagi');
    }
};
