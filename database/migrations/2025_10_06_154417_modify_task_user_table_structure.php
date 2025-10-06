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
        Schema::table('task_user', function (Blueprint $table) {
            // Drop the existing id column
            $table->dropColumn('id');
        });

        // Add a composite primary key
        Schema::table('task_user', function (Blueprint $table) {
            $table->primary(['task_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('task_user', function (Blueprint $table) {
            // Drop the composite primary key
            $table->dropPrimary(['task_id', 'user_id']);

            // Add back the id column
            $table->id()->first();
        });
    }
};
