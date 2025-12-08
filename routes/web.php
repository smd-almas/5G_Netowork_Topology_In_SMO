<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\BenchmarkController;


Route::get('/icon/{name}', function ($name) {

    $path = storage_path("app/icons/" . $name);

    if (!file_exists($path)) {
        abort(404, "File does not exist: $path");
    }

    // Read SVG file
    $svg = file_get_contents($path);

    // Force SVG MIME type
    return response($svg, 200)
        ->header('Content-Type', 'image/svg+xml; charset=utf-8')
        ->header('X-Content-Type-Options', 'nosniff');
});

Route::get('/', [\App\Http\Controllers\GraphController::class, 'index']);


Route::get('/results', [ResultsController::class, 'index'])->name('results.index');


Route::post('/benchmark/update', [BenchmarkController::class, 'update'])->name('benchmark.update');

