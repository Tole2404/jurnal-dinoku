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
        Schema::table('beribadah_habits', function (Blueprint $table) {
            // Drop the existing foreign key
            $table->dropForeign(['student_id']);
            
            // Add the new foreign key referencing students table
            $table->foreign('student_id')
                  ->references('id')
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beribadah_habits', function (Blueprint $table) {
            // Drop the new foreign key
            $table->dropForeign(['student_id']);
            
            // Restore the original foreign key
            $table->foreign('student_id')
                  ->references('id')
                  ->on('student_profiles')
                  ->onDelete('cascade');
        });
    }
};
