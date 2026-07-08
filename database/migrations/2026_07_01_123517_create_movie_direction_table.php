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
        Schema::create('movie_direction', function (Blueprint $table) {
            $table->integer('dir_id');
            $table->integer('mov_id');
            $table->foreign('dir_id')->references('dir_id')->on('director');
            $table->foreign('mov_id')->references('mov_id')->on('movie');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_direction');
    }
};
