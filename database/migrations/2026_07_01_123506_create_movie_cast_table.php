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
        Schema::create('movie_cast', function (Blueprint $table) {
            $table->integer('act_id');
            $table->integer('mov_id');
            $table->string('role',30);
            $table->foreign('act_id')->references('act_id')->on('actor');
            $table->foreign('mov_id')->references('mov_id')->on('movie');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_cast');
    }
};
