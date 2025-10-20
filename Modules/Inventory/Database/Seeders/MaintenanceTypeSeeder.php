<?php

namespace Modules\Inventory\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Inventory\Entities\MaintenanceType;

class MaintenanceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $maintenanceTypes = [
            [
                'name' => 'Mantenimiento Preventivo',
                'description' => 'Mantenimiento programado para prevenir fallas',
                'frequency' => 90, // cada 90 días
                'checklist' => [
                    'Revisar estado físico del equipo',
                    'Limpiar componentes internos',
                    'Verificar conexiones',
                    'Actualizar firmware si es necesario',
                    'Probar funcionalidad',
                ]
            ],
            [
                'name' => 'Mantenimiento Correctivo',
                'description' => 'Mantenimiento para reparar equipos dañados',
                'frequency' => 0, // no programado
                'checklist' => [
                    'Diagnosticar problema',
                    'Identificar componentes dañados',
                    'Reemplazar o reparar componentes',
                    'Probar equipo reparado',
                    'Documentar reparación',
                ]
            ],
            [
                'name' => 'Calibración',
                'description' => 'Calibración de equipos de medición',
                'frequency' => 180, // cada 6 meses
                'checklist' => [
                    'Verificar parámetros actuales',
                    'Ajustar configuración según estándares',
                    'Probar precisión',
                    'Generar certificado de calibración',
                ]
            ],
            [
                'name' => 'Actualización de Firmware',
                'description' => 'Actualización de software de equipos',
                'frequency' => 120, // cada 4 meses
                'checklist' => [
                    'Verificar versión actual',
                    'Descargar última versión estable',
                    'Hacer backup de configuración',
                    'Instalar actualización',
                    'Verificar funcionalidad',
                    'Restaurar configuración',
                ]
            ],
        ];

        foreach ($maintenanceTypes as $type) {
            MaintenanceType::create($type);
        }
    }
}
