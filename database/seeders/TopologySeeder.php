<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Node;
use App\Models\Edge;

class TopologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $nodes = [ /*=========================================
             * SERVER BOXES
             =========================================*/
            [
                'id' => 'SRV-1-BOX',
                'label' => 'Server-1 (Core)',
                'group' => 'SERVER_BOX',
                'x' => 300,
                'y' => 450,
                'lat' => 15.1500,
                'lon' => 77.3600,
                'location_name' => 'Data Center A, Guntakal'
            ],
            [
                'id' => 'SRV-3-BOX',
                'label' => 'Server-3 (RAN)',
                'group' => 'SERVER_BOX',
                'x' => 950,
                'y' => 450,
                'lat' => 15.1550,
                'lon' => 77.3650,
                'location_name' => 'RAN Platform, Guntakal'
            ],
            [
                'id' => 'SRV-2-BOX',
                'label' => 'Server-2 (UPF)',
                'group' => 'SERVER_BOX',
                'x' => 300,
                'y' => 1050,
                'lat' => 15.1400,
                'lon' => 77.3550,
                'location_name' => 'Edge Site B, Guntakal'
            ],

            /*=========================================
             * CORE (INSIDE SRV-1)
             =========================================*/
            ['id'=>'AMF','label'=>'AMF','group'=>'CORE','vnf_type'=>'AMF','parent'=>'SRV-1-BOX',
             'x'=>300,'y'=>250,'status'=>'active','icon'=>'icons/amf.png',
             'lat'=>15.1501,'lon'=>77.3601,'location_name'=>'AMF Node, Data Center A'],

            ['id'=>'SMF','label'=>'SMF','group'=>'CORE','vnf_type'=>'SMF','parent'=>'SRV-1-BOX',
             'x'=>300,'y'=>380,'status'=>'active','icon'=>'icons/smf.png',
             'lat'=>15.1502,'lon'=>77.3602,'location_name'=>'SMF Node, Data Center A'],

            ['id'=>'NRF','label'=>'NRF','group'=>'CORE','vnf_type'=>'NRF','parent'=>'SRV-1-BOX',
             'x'=>300,'y'=>510,'status'=>'active','icon'=>'icons/nrf.png',
             'lat'=>15.1503,'lon'=>77.3603,'location_name'=>'NRF Node, Data Center A'],

            ['id'=>'UDM','label'=>'UDM','group'=>'CORE','vnf_type'=>'UDM','parent'=>'SRV-1-BOX',
             'x'=>300,'y'=>640,'status'=>'inactive','icon'=>'icons/udm.png',
             'lat'=>15.1504,'lon'=>77.3604,'location_name'=>'UDM Node, Data Center A'],

            ['id'=>'AUSF','label'=>'AUSF','group'=>'CORE','vnf_type'=>'AUSF','parent'=>'SRV-1-BOX',
             'x'=>300,'y'=>770,'status'=>'active','icon'=>'icons/ausf.png',
             'lat'=>15.1505,'lon'=>77.3605,'location_name'=>'AUSF Node, Data Center A'],

            ['id'=>'PCF','label'=>'PCF','group'=>'CORE','vnf_type'=>'PCF','parent'=>'SRV-1-BOX',
             'x'=>300,'y'=>900,'status'=>'active','icon'=>'icons/pcf.png',
             'lat'=>15.1506,'lon'=>77.3606,'location_name'=>'PCF Node, Data Center A'],

            /*=========================================
             * UPF (INSIDE SRV-2)
             =========================================*/
            ['id'=>'UPF','label'=>'UPF','group'=>'CORE','vnf_type'=>'UPF','parent'=>'SRV-2-BOX',
             'x'=>200,'y'=>450,'status'=>'active','icon'=>'icons/upf.png',
             'lat'=>15.1401,'lon'=>77.3551,'location_name'=>'UPF Node, Edge Site B'],

            /*=========================================
             * CU/DU (INSIDE SRV-3)
             =========================================*/
            ['id'=>'CU-CP','label'=>'CU-CP','group'=>'CU','vnf_type'=>'CU-CP','parent'=>'SRV-3-BOX',
             'x'=>950,'y'=>350,'status'=>'active','icon'=>'icons/cu_cp.png',
             'lat'=>15.1551,'lon'=>77.3651,'location_name'=>'CU-CP Node, RAN Platform'],

            ['id'=>'CU-UP','label'=>'CU-UP','group'=>'CU','vnf_type'=>'CU-UP','parent'=>'SRV-3-BOX',
             'x'=>950,'y'=>500,'status'=>'active','icon'=>'icons/cu_up.png',
             'lat'=>15.1552,'lon'=>77.3652,'location_name'=>'CU-UP Node, RAN Platform'],

            ['id'=>'DU-1','label'=>'DU-1','group'=>'DU','vnf_type'=>'DU','parent'=>'SRV-3-BOX',
             'x'=>1150,'y'=>350,'status'=>'active','icon'=>'icons/du.png',
             'lat'=>15.1560,'lon'=>77.3660,'location_name'=>'DU-1 Node, RAN Platform'],

            ['id'=>'DU-2','label'=>'DU-2','group'=>'DU','vnf_type'=>'DU','parent'=>'SRV-3-BOX',
             'x'=>1150,'y'=>500,'status'=>'inactive','icon'=>'icons/du.png',
             'lat'=>15.1565,'lon'=>77.3665,'location_name'=>'DU-2 Node, RAN Platform'],

            /*=========================================
             * RUs
             =========================================*/
            ['id'=>'RU-1','label'=>'RU-1','group'=>'RU','vnf_type'=>'RU',
             'x'=>1450,'y'=>320,'status'=>'active','icon'=>'icons/ru.png',
             'lat'=>15.1600,'lon'=>77.3700,'location_name'=>'RU-1 Site'],

            ['id'=>'RU-2','label'=>'RU-2','group'=>'RU','vnf_type'=>'RU',
             'x'=>1450,'y'=>450,'status'=>'active','icon'=>'icons/ru.png',
             'lat'=>15.1590,'lon'=>77.3690,'location_name'=>'RU-2 Site'],

            ['id'=>'RU-3','label'=>'RU-3','group'=>'RU','vnf_type'=>'RU',
             'x'=>1450,'y'=>570,'status'=>'inactive','icon'=>'icons/ru.png',
             'lat'=>15.1580,'lon'=>77.3680,'location_name'=>'RU-3 Site'],

            /*=========================================
             * UEs
             =========================================*/
            ['id'=>'UE-1','label'=>'UE-1','group'=>'UE','vnf_type'=>'UE',
             'x'=>1750,'y'=>320,'status'=>'active','icon'=>'icons/ue_phone.png',
             'lat'=>15.1620,'lon'=>77.3710,'location_name'=>'UE-1 (Phone)'],

            ['id'=>'UE-2','label'=>'UE-2','group'=>'UE','vnf_type'=>'UE',
             'x'=>1750,'y'=>450,'status'=>'inactive','icon'=>'icons/ue_laptop.png',
             'lat'=>15.1610,'lon'=>77.3720,'location_name'=>'UE-2 (Laptop)'],

            ['id'=>'UE-3','label'=>'UE-3','group'=>'UE','vnf_type'=>'UE',
             'x'=>1750,'y'=>570,'status'=>'active','icon'=>'icons/ue_car.png',
             'lat'=>15.1630,'lon'=>77.3730,'location_name'=>'UE-3 (Car)'],
       
    ];

    foreach ($nodes as $n) {
        Node::create($n);
    }

    $edges = [
       
       // CORE
            ['source'=>'AMF','target'=>'SMF'],
            ['source'=>'SMF','target'=>'NRF'],
            ['source'=>'AMF','target'=>'UDM'],
            ['source'=>'AMF','target'=>'AUSF'],
            ['source'=>'SMF','target'=>'PCF'],

            // UPF restored
            ['source'=>'SMF','target'=>'UPF'],

            // CU/DU
            ['source'=>'AMF','target'=>'CU-CP'],
            ['source'=>'SMF','target'=>'CU-UP'],
            ['source'=>'CU-CP','target'=>'DU-1'],
            ['source'=>'CU-UP','target'=>'DU-1'],
            ['source'=>'CU-CP','target'=>'DU-2'],
            ['source'=>'CU-UP','target'=>'DU-2'],

            // RAN
            ['source'=>'DU-1','target'=>'RU-1'],
            ['source'=>'DU-1','target'=>'RU-2'],
            ['source'=>'DU-2','target'=>'RU-3'],

            // UE
            ['source'=>'RU-1','target'=>'UE-1'],
            ['source'=>'RU-2','target'=>'UE-2'],
            ['source'=>'RU-1','target'=>'UE-3'],
    ];

    foreach ($edges as $e) {
        Edge::create($e);
    }
}
}
