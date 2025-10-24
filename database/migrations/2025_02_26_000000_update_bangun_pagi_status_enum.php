<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateBangunPagiStatusEnum extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE bangun_pagi MODIFY COLUMN status ENUM('terlewat', 'sekarang', 'akan_datang', 'selesai') NOT NULL DEFAULT 'akan_datang'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE bangun_pagi MODIFY COLUMN status ENUM('terlewat', 'sekarang', 'akan_datang') NOT NULL DEFAULT 'akan_datang'");
    }
}
