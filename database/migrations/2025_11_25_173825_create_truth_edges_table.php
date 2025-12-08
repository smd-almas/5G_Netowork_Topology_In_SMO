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
    Schema::create('truth_edges', function (Blueprint $table) {
        $table->id();
        $table->string('scenario'); // 'small', 'medium', 'large'
        $table->string('source');
        $table->string('target');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('truth_edges');
    }
};
