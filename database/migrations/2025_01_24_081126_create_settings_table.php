<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Admin Dashboard'],
            ['key' => 'site_description', 'value' => 'Welcome to our admin dashboard'],
            ['key' => 'admin_email', 'value' => 'admin@example.com'],
            ['key' => 'pagination_limit', 'value' => '10'],
        ];

        DB::table('settings')->insert($settings);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
