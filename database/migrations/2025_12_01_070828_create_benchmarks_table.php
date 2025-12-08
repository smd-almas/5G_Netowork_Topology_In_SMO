<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('benchmarks', function (Blueprint $table) {
            $table->id();
            $table->integer('nodes');
            $table->integer('edges');
            $table->float('db_time_ms');           // time spent on DB queries (ms)
            $table->float('backend_time_ms');      // total controller time (ms)
            $table->float('frontend_render_ms')->default(0);   // filled by JS later
            $table->float('total_page_load_ms')->default(0);   // backend + frontend
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benchmarks');
    }
};
