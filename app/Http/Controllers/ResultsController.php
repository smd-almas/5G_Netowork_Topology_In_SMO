<?php

namespace App\Http\Controllers;

use App\Models\Node;
use App\Models\Edge;
use App\Models\TruthEdge;
use App\Models\Benchmark;
use Illuminate\Support\Facades\DB;

class ResultsController extends Controller
{
    public function index()
    {
        // ====== START BACKEND TIMER ======
        $backendStart = microtime(true);

        // ====== DB-TIMED BLOCK ======
        $dbStart = microtime(true);

        // Basic counts
        $totalNodes      = Node::count();
        $totalEdges      = Edge::count();
        $totalTruthEdges = TruthEdge::count();

        // TP
        $tp = DB::table('edges as e')
            ->join('truth_edges as t', function ($join) {
                $join->on('e.source', '=', 't.source')
                     ->on('e.target', '=', 't.target');
            })
            ->count();

        // FP
        $fp = DB::table('edges as e')
            ->leftJoin('truth_edges as t', function ($join) {
                $join->on('e.source', '=', 't.source')
                     ->on('e.target', '=', 't.target');
            })
            ->whereNull('t.id')
            ->count();

        // FN
        $fn = DB::table('truth_edges as t')
            ->leftJoin('edges as e', function ($join) {
                $join->on('e.source', '=', 't.source')
                     ->on('e.target', '=', 't.target');
            })
            ->whereNull('e.id')
            ->count();

        // Node degree distribution
        $nodeDegrees = DB::table('nodes as n')
            ->leftJoin('edges as e1', 'n.id', '=', 'e1.source') // out-degree
            ->leftJoin('edges as e2', 'n.id', '=', 'e2.target') // in-degree
            ->select(
                'n.id as node',
                DB::raw('COUNT(DISTINCT e1.id) as out_degree'),
                DB::raw('COUNT(DISTINCT e2.id) as in_degree'),
                DB::raw('(COUNT(DISTINCT e1.id) + COUNT(DISTINCT e2.id)) as total_degree')
            )
            ->groupBy('n.id')
            ->orderBy('n.id')
            ->get();

        $dbTimeMs = (microtime(true) - $dbStart) * 1000.0; // ms

        // ====== DERIVED METRICS ======
        $precision = ($tp + $fp) > 0 ? $tp / ($tp + $fp) : 0;
        $recall    = ($tp + $fn) > 0 ? $tp / ($tp + $fn) : 0;
        $f1        = ($precision + $recall) > 0
            ? 2 * $precision * $recall / ($precision + $recall)
            : 0;

        $accuracy  = $totalTruthEdges > 0 ? $tp / $totalTruthEdges : 0;

        $summary = [
            'total_nodes'       => $totalNodes,
            'total_edges'       => $totalEdges,
            'total_truth_edges' => $totalTruthEdges,
        ];

        $metrics = [
            'tp'        => $tp,
            'fp'        => $fp,
            'fn'        => $fn,
            'precision' => $precision,
            'recall'    => $recall,
            'f1'        => $f1,
            'accuracy'  => $accuracy,
        ];

        // ====== END BACKEND TIMER ======
        $backendTimeMs = (microtime(true) - $backendStart) * 1000.0;

        // ====== CREATE BENCHMARK ROW (FRONTEND FIELDS 0 FOR NOW) ======
        $benchmark = Benchmark::create([
            'nodes'              => $totalNodes,
            'edges'              => $totalEdges,
            'db_time_ms'         => $dbTimeMs,
            'backend_time_ms'    => $backendTimeMs,
            'frontend_render_ms' => 0,
            'total_page_load_ms' => 0,
        ]);

        // All past benchmarks (for scalability graph)
        $benchmarks = Benchmark::orderBy('created_at')->get();

        // For performance table we can use the latest benchmark row
        $latestBenchmark = $benchmarks->last();

        $performance = [
            'db_time_ms'         => $latestBenchmark?->db_time_ms ?? $dbTimeMs,
            'backend_time_ms'    => $latestBenchmark?->backend_time_ms ?? $backendTimeMs,
            'frontend_render_ms' => $latestBenchmark?->frontend_render_ms ?? 0,
            'total_page_load_ms' => $latestBenchmark?->total_page_load_ms ?? 0,
        ];

        return view('results', [
            'summary'        => $summary,
            'metrics'        => $metrics,
            'nodeDegrees'    => $nodeDegrees,
            'performance'    => $performance,
            'benchmarks'     => $benchmarks,
            'benchmarkId'    => $benchmark->id,
        ]);
    }
}
