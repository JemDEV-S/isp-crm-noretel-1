<?php

return [
    'name' => 'Trabajo de Campo',
    'icon' => 'fas fa-hard-hat',
    'description' => 'Gestión de operaciones de campo',
    'group' => 'operations',
    'order' => 40,
    'modules' => [
        'field-operations' => [
            'name' => 'Operaciones de Campo',
            'icon' => 'fas fa-clipboard-list',
            'description' => 'Gestión de trabajo de campo',
            'actions' => [
                'view' => 'Ver operaciones de campo',
                'create' => 'Crear operaciones',
                'edit' => 'Editar operaciones',
                'delete' => 'Eliminar operaciones',
                'assign' => 'Asignar técnicos',
                'complete' => 'Completar operaciones',
                'manage' => 'Gestión completa'
            ]
        ],
        'work-orders' => [
            'name' => 'Órdenes de Trabajo',
            'icon' => 'fas fa-tasks',
            'description' => 'Gestión de órdenes de trabajo',
            'actions' => [
                'view' => 'Ver órdenes de trabajo',
                'create' => 'Crear órdenes',
                'edit' => 'Editar órdenes',
                'delete' => 'Eliminar órdenes',
                'assign' => 'Asignar técnicos',
                'complete' => 'Completar órdenes',
                'cancel' => 'Cancelar órdenes',
                'manage' => 'Gestión completa'
            ]
        ]
    ]
];
