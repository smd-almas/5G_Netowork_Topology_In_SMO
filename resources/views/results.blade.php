<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>5G Topology – Results & Analysis</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1, h2 { text-align: center; }
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #555;
            padding: 8px 12px;
            text-align: center;
        }
        th { background: #eee; }
        .charts {
            width: 80%;
            margin: 30px auto;
        }
        .chart-container {
            margin-bottom: 40px;
        }
    </style>
</head>
<body>

<h1>5G Network Topology – Results & Analysis</h1>

{{-- ================== SUMMARY TABLE ================== --}}
<h2>Topology Summary</h2>
<table>
    <tr>
        <th>Total Nodes</th>
        <th>Total Inferred Edges</th>
        <th>Total Ground-Truth Edges</th>
    </tr>
    <tr>
        <td>{{ $summary['total_nodes'] }}</td>
        <td>{{ $summary['total_edges'] }}</td>
        <td>{{ $summary['total_truth_edges'] }}</td>
    </tr>
</table>

{{-- ================== LINK METRICS TABLE ================== --}}
<h2>Link Inference Metrics</h2>
<table>
    <tr>
        <th>TP</th>
        <th>FP</th>
        <th>FN</th>
        <th>Precision</th>
        <th>Recall</th>
        <th>F1-Score</th>
        <th>Accuracy (%)</th>
    </tr>
    <tr>
        <td>{{ $metrics['tp'] }}</td>
        <td>{{ $metrics['fp'] }}</td>
        <td>{{ $metrics['fn'] }}</td>
        <td>{{ number_format($metrics['precision'], 4) }}</td>
        <td>{{ number_format($metrics['recall'], 4) }}</td>
        <td>{{ number_format($metrics['f1'], 4) }}</td>
        <td>{{ number_format($metrics['accuracy'] * 100, 2) }}</td>
    </tr>
</table>

{{-- ================== NODE DEGREE DISTRIBUTION ================== --}}
<h2>Node Degree Distribution</h2>
<table>
    <tr>
        <th>Node</th>
        <th>In-degree</th>
        <th>Out-degree</th>
        <th>Total Degree</th>
    </tr>
    @foreach($nodeDegrees as $row)
        <tr>
            <td>{{ $row->node }}</td>
            <td>{{ $row->in_degree }}</td>
            <td>{{ $row->out_degree }}</td>
            <td>{{ $row->total_degree }}</td>
        </tr>
    @endforeach
</table>

{{-- ================== BACKEND & FRONTEND PERFORMANCE ================== --}}
<h2>Performance Metrics </h2>
<table>
    <tr>
        <th>Metric</th>
        <th>Time (ms)</th>
    </tr>
    <tr>
        <td>DB Query Time</td>
        <td>{{ number_format($performance['db_time_ms'], 3) }}</td>
    </tr>
    <tr>
        <td>Backend Processing Time</td>
        <td>{{ number_format($performance['backend_time_ms'], 3) }}</td>
    </tr>
    <tr>
        <td>Frontend Render Time</td>
        <td>{{ number_format($performance['frontend_render_ms'], 3) }}</td>
    </tr>
    <tr>
        <td>Total Page Load Time</td>
        <td>{{ number_format($performance['total_page_load_ms'], 3) }}</td>
    </tr>
</table>

<div class="charts">
    {{-- TP / FP / FN --}}
    <div class="chart-container">
        <h2>TP / FP / FN</h2>
        <canvas id="countChart"></canvas>
    </div>

    {{-- Metrics --}}
    <div class="chart-container">
        <h2>Precision, Recall, F1, Accuracy</h2>
        <canvas id="metricChart"></canvas>
    </div>

    {{-- Scalability --}}
    <div class="chart-container">
        <h2>Scalability: Nodes vs Total Page Load Time</h2>
        <canvas id="scalabilityChart"></canvas>
    </div>
</div>

<script>
    // === Data from backend ===
    const metrics      = @json($metrics);
    const benchmarkId  = {{ $benchmarkId ?? 'null' }};
    const benchNodes   = @json($benchmarks->pluck('nodes'));
    const benchTotals  = @json($benchmarks->pluck('total_page_load_ms'));
    const benchBackend = @json($benchmarks->pluck('backend_time_ms'));

    // -------- Bar chart for TP / FP / FN --------
    const countCtx = document.getElementById('countChart').getContext('2d');
    new Chart(countCtx, {
        type: 'bar',
        data: {
            labels: ['TP', 'FP', 'FN'],
            datasets: [{
                label: 'Counts',
                data: [metrics.tp, metrics.fp, metrics.fn]
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // -------- Bar chart for Precision / Recall / F1 / Accuracy --------
    const metricCtx = document.getElementById('metricChart').getContext('2d');
    new Chart(metricCtx, {
        type: 'bar',
        data: {
            labels: ['Precision', 'Recall', 'F1', 'Accuracy'],
            datasets: [{
                label: 'Value',
                data: [
                    metrics.precision,
                    metrics.recall,
                    metrics.f1,
                    metrics.accuracy
                ]
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 1
                }
            }
        }
    });

    // -------- Line chart for Scalability (Nodes vs Total Page Load Time) --------
    const scaleCtx = document.getElementById('scalabilityChart').getContext('2d');
    new Chart(scaleCtx, {
        type: 'line',
        data: {
            labels: benchNodes,
            datasets: [
                {
                    label: 'Total Page Load (ms)',
                    data: benchTotals,
                    tension: 0.3
                },
                {
                    label: 'Backend Time (ms)',
                    data: benchBackend,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: { title: { display: true, text: 'Number of Nodes' } },
                y: { title: { display: true, text: 'Time (ms)' }, beginAtZero: true }
            }
        }
    });

    // -------- REAL FRONTEND TIMING: window load --------
    // This measures how long the browser takes to load & render this results page.
    window.addEventListener('load', function () {
        if (!benchmarkId) return;

        // Time since navigation started
        const totalMs = performance.now();
        const renderMs = totalMs; // you can refine this if you want

        fetch("{{ route('benchmark.update') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
            },
            body: JSON.stringify({
                id: benchmarkId,
                render_ms: renderMs,
                total_ms: totalMs
            })
        }).catch(e => console.error(e));
    });
</script>

</body>
</html>
