<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('nodes', function (Blueprint $table) {
        $table->string('id')->primary();
        $table->string('label');
        $table->string('group');
        $table->string('vnf_type')->nullable();
        $table->string('parent')->nullable();
        $table->integer('x');
        $table->integer('y');
        $table->string('status')->nullable();
        $table->string('icon')->nullable();
        $table->decimal('lat', 10, 6)->nullable();
        $table->decimal('lon', 10, 6)->nullable();
        $table->string('location_name')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nodes');
    }
};
