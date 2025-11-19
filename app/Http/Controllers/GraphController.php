<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Node;
use App\Models\Edge;

class GraphController extends Controller
{
    public function index()
    {
        // Fetch all nodes and edges from PostgreSQL
        $nodes = Node::all();
        $edges = Edge::all();

        return view('graph', compact('nodes', 'edges'));
    }
}
