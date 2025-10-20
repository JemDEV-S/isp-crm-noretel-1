<?php

return [
    'name' => 'Inventario',
    'icon' => 'fas fa-boxes',
    'description' => 'Gestión de inventario y equipamiento',
    'group' => 'operations',
    'order' => 45,
    'modules' => [
        'inventory' => [
            'name' => 'Inventario',
            'icon' => 'fas fa-warehouse',
            'description' => 'Gestión de inventario',
            'actions' => [
                'view' => 'Ver inventario',
                'create' => 'Agregar items al inventario',
                'edit' => 'Editar items',
                'delete' => 'Eliminar items',
                'transfer' => 'Transferir items',
                'adjust' => 'Ajustar inventario',
                'manage' => 'Gestión completa'
            ]
        ],
        'equipment' => [
            'name' => 'Equipamiento',
            'icon' => 'fas fa-wifi',
            'description' => 'Gestión de equipamiento',
            'actions' => [
                'view' => 'Ver equipamiento',
                'create' => 'Registrar equipamiento',
                'edit' => 'Editar equipamiento',
                'delete' => 'Eliminar equipamiento',
                'assign' => 'Asignar equipamiento',
                'manage' => 'Gestión completa'
            ]
        ]
    ]
];
