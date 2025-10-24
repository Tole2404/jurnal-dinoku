<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSemesterReportsTable extends Migration
{
    public function up()
    {
        Schema::create('semester_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id')->constrained()->onDelete('cascade');
            $table->string('academic_year');
            $table->string('semester');
            $table->json('habits');
            $table->timestamps();

            $table->unique(['users_id', 'semester']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('semester_reports');
    }
}
