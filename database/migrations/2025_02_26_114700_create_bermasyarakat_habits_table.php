<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bermasyarakat_habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('kegiatan')->nullable();
            $table->string('perasaan')->nullable();
            $table->string('keterangan')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status', ['terlewat', 'sekarang', 'akan_datang', 'selesai'])->default('akan_datang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bermasyarakat_habits');
    }
};
