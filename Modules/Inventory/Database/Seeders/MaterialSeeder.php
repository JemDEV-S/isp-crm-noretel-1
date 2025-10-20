<?php

namespace Modules\Inventory\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Inventory\Entities\Material;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $materials = [
            // Cables
            [
                'name' => 'Cable UTP Cat6 Interior',
                'type' => 'Cable',
                'unit_of_measure' => 'metros',
                'current_stock' => 500,
                'minimum_stock' => 200,
                'cost' => 0.85,
            ],
            [
                'name' => 'Cable UTP Cat6 Exterior',
                'type' => 'Cable',
                'unit_of_measure' => 'metros',
                'current_stock' => 300,
                'minimum_stock' => 150,
                'cost' => 1.20,
            ],
            [
                'name' => 'Cable Fibra Óptica Monomodo 12H',
                'type' => 'Cable',
                'unit_of_measure' => 'metros',
                'current_stock' => 1000,
                'minimum_stock' => 500,
                'cost' => 2.50,
            ],
            [
                'name' => 'Cable Coaxial RG6',
                'type' => 'Cable',
                'unit_of_measure' => 'metros',
                'current_stock' => 400,
                'minimum_stock' => 200,
                'cost' => 0.60,
            ],

            // Conectores
            [
                'name' => 'Conector RJ45 Cat6',
                'type' => 'Conector',
                'unit_of_measure' => 'unidades',
                'current_stock' => 1000,
                'minimum_stock' => 300,
                'cost' => 0.15,
            ],
            [
                'name' => 'Conector SC/APC Fibra Óptica',
                'type' => 'Conector',
                'unit_of_measure' => 'unidades',
                'current_stock' => 200,
                'minimum_stock' => 50,
                'cost' => 1.80,
            ],
            [
                'name' => 'Conector LC/UPC Fibra Óptica',
                'type' => 'Conector',
                'unit_of_measure' => 'unidades',
                'current_stock' => 150,
                'minimum_stock' => 40,
                'cost' => 2.00,
            ],

            // Accesorios
            [
                'name' => 'Caja de Empalme Fibra Óptica 12H',
                'type' => 'Accesorio',
                'unit_of_measure' => 'unidades',
                'current_stock' => 25,
                'minimum_stock' => 10,
                'cost' => 18.50,
            ],
            [
                'name' => 'Roseta de Pared 2 Puertos',
                'type' => 'Accesorio',
                'unit_of_measure' => 'unidades',
                'current_stock' => 100,
                'minimum_stock' => 30,
                'cost' => 2.50,
            ],
            [
                'name' => 'Grapa Plástica para Cable',
                'type' => 'Accesorio',
                'unit_of_measure' => 'unidades',
                'current_stock' => 500,
                'minimum_stock' => 200,
                'cost' => 0.05,
            ],
            [
                'name' => 'Cinta Aislante',
                'type' => 'Accesorio',
                'unit_of_measure' => 'rollos',
                'current_stock' => 50,
                'minimum_stock' => 20,
                'cost' => 1.80,
            ],

            // Herrramientas
            [
                'name' => 'Pinza Ponchadora RJ45',
                'type' => 'Herramienta',
                'unit_of_measure' => 'unidades',
                'current_stock' => 8,
                'minimum_stock' => 5,
                'cost' => 25.00,
            ],
            [
                'name' => 'Fusionadora de Fibra Óptica',
                'type' => 'Herramienta',
                'unit_of_measure' => 'unidades',
                'current_stock' => 2,
                'minimum_stock' => 1,
                'cost' => 1500.00,
            ],

            // Montaje
            [
                'name' => 'Poste de Concreto 9m',
                'type' => 'Estructura',
                'unit_of_measure' => 'unidades',
                'current_stock' => 15,
                'minimum_stock' => 5,
                'cost' => 180.00,
            ],
            [
                'name' => 'Abrazadera para Poste',
                'type' => 'Estructura',
                'unit_of_measure' => 'unidades',
                'current_stock' => 100,
                'minimum_stock' => 30,
                'cost' => 3.50,
            ],
        ];

        foreach ($materials as $material) {
            Material::create($material);
        }
    }
}
