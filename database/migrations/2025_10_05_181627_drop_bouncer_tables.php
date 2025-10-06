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
        // Drop bouncer tables in correct order to handle foreign key constraints
        Schema::dropIfExists('assigned_permissions');
        Schema::dropIfExists('assigned_roles');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('abilities');
        Schema::dropIfExists('roles');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate bouncer tables (if needed for rollback)
        Schema::create('abilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->morphs('entity');
            $table->boolean('only_owned')->default(false);
            $table->json('options')->nullable();
            $table->integer('scope')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->morphs('entity');
            $table->boolean('only_owned')->default(false);
            $table->json('options')->nullable();
            $table->integer('scope')->nullable();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->morphs('entity');
            $table->integer('level')->nullable();
            $table->integer('scope')->nullable();
            $table->timestamps();
        });

        Schema::create('assigned_roles', function (Blueprint $table) {
            $table->id();
            $table->morphs('entity');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->morphs('restricted_to');
            $table->timestamps();
        });

        Schema::create('assigned_permissions', function (Blueprint $table) {
            $table->id();
            $table->morphs('entity');
            $table->foreignId('ability_id')->constrained()->onDelete('cascade');
            $table->morphs('restricted_to');
            $table->timestamps();
        });
    }
};
