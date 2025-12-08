<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruthEdgesSeeder extends Seeder
{
    public function run(): void
    {
        // Example: SMALL SCENARIO
        DB::table('truth_edges')->insert([
            [ 'scenario' => 'small', 'source' => 'UE-1', 'target' => 'RU-1' ],
            [ 'scenario' => 'small', 'source' => 'RU-1', 'target' => 'DU-1' ],
            [ 'scenario' => 'small', 'source' => 'DU-1', 'target' => 'CU-1' ],
            [ 'scenario' => 'small', 'source' => 'CU-1', 'target' => 'AMF' ],
            [ 'scenario' => 'small', 'source' => 'AMF',  'target' => 'SMF' ],
            [ 'scenario' => 'small', 'source' => 'SMF',  'target' => 'UPF' ],
            // 👉 add all real expected links for "small" here

            // Example: MEDIUM SCENARIO (change scenario name)
            // [ 'scenario' => 'medium', 'source' => 'UE-1', 'target' => 'RU-1' ],
            // ...
        ]);
    }
}

