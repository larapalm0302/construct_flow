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
        Schema::create('construct', function (Blueprint $table) {
            $table->id();
            $table->string('project_code')->unique();
            $table->string('name');
            $table->enum('status', ['planned', 'active', 'on_hold', 'completed', 'cancelled']);
            $table->date('start_date');
            $table->timestamps();
        });

        Schema::create('site', function (Blueprint $table) {
            $table->id();
            $table->string('site_code')->unique();
            $table->string('name');
            $table->string('city');
            $table->string('country', 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site');
        Schema::dropIfExists('construct');
    }
};
