<?php

namespace Modules\Inventory\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Inventory\Entities\Equipment;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $equipment = [
            // Routers
            [
                'equipment_type' => 'Router',
                'model' => 'MikroTik RB4011',
                'status' => 'disponible',
                'current_stock' => 15,
                'minimum_stock' => 5,
                'location' => 'Bodega Principal - Estante A1',
            ],
            [
                'equipment_type' => 'Router',
                'model' => 'Ubiquiti EdgeRouter X',
                'status' => 'disponible',
                'current_stock' => 8,
                'minimum_stock' => 3,
                'location' => 'Bodega Principal - Estante A2',
            ],

            // ONUs
            [
                'equipment_type' => 'ONU',
                'model' => 'Huawei EchoLife HG8546M',
                'status' => 'disponible',
                'current_stock' => 50,
                'minimum_stock' => 20,
                'location' => 'Bodega Principal - Estante B1',
            ],
            [
                'equipment_type' => 'ONU',
                'model' => 'ZTE F670L',
                'status' => 'disponible',
                'current_stock' => 30,
                'minimum_stock' => 15,
                'location' => 'Bodega Principal - Estante B2',
            ],
            [
                'equipment_type' => 'ONU',
                'model' => 'TP-Link TX-6610',
                'status' => 'disponible',
                'current_stock' => 12,
                'minimum_stock' => 10,
                'location' => 'Bodega Principal - Estante B3',
            ],

            // Switches
            [
                'equipment_type' => 'Switch',
                'model' => 'TP-Link TL-SG1024',
                'status' => 'disponible',
                'current_stock' => 10,
                'minimum_stock' => 5,
                'location' => 'Bodega Principal - Estante C1',
            ],
            [
                'equipment_type' => 'Switch',
                'model' => 'Cisco SG350-28',
                'status' => 'disponible',
                'current_stock' => 3,
                'minimum_stock' => 2,
                'location' => 'Bodega Principal - Estante C2',
            ],

            // Antenas
            [
                'equipment_type' => 'Antena',
                'model' => 'Ubiquiti NanoBeam AC Gen2',
                'status' => 'disponible',
                'current_stock' => 25,
                'minimum_stock' => 10,
                'location' => 'Bodega Principal - Estante D1',
            ],
            [
                'equipment_type' => 'Antena',
                'model' => 'MikroTik LHG 5',
                'status' => 'disponible',
                'current_stock' => 18,
                'minimum_stock' => 8,
                'location' => 'Bodega Principal - Estante D2',
            ],

            // Módulos SFP
            [
                'equipment_type' => 'Módulo SFP',
                'model' => 'SFP 1.25G LC 20KM',
                'status' => 'disponible',
                'current_stock' => 40,
                'minimum_stock' => 15,
                'location' => 'Bodega Principal - Cajón E1',
            ],
        ];

        foreach ($equipment as $item) {
            Equipment::create($item);
        }
    }
}
