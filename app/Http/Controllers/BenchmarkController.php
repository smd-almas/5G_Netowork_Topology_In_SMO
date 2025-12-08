<?php

namespace App\Http\Controllers;

use App\Models\Benchmark;
use Illuminate\Http\Request;

class BenchmarkController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'id'        => 'required|integer|exists:benchmarks,id',
            'render_ms' => 'required|numeric',
            'total_ms'  => 'required|numeric',
        ]);

        $b = Benchmark::find($request->id);
        if ($b) {
            $b->frontend_render_ms = $request->render_ms;
            $b->total_page_load_ms = $request->total_ms + $b->backend_time_ms;
            $b->save();
        }

        return response()->json(['success' => true]);
    }
}

