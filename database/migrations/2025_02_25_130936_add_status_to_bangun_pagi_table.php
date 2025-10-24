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
        Schema::table('bangun_pagi', function (Blueprint $table) {
            $table->enum('status', ['terlewat', 'sekarang', 'akan_datang'])->default('akan_datang')->after('keterangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bangun_pagi', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
