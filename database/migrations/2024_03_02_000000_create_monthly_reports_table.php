<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonthlyReportsTable extends Migration
{
    public function up()
    {
        Schema::create('monthly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('bulan');
            $table->year('tahun')->default(2025);
            $table->json('habits');
            $table->timestamps();
            
            // Unique constraint untuk kombinasi user_id, bulan, dan tahun
            $table->unique(['user_id', 'bulan', 'tahun'], 'monthly_reports_user_bulan_tahun_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('monthly_reports');
    }
}
