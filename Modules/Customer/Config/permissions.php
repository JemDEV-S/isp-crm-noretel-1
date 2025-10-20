<?php

return [
    'name' => 'Clientes',
    'icon' => 'fas fa-users',
    'description' => 'Gestión de clientes y prospectos',
    'group' => 'operations',
    'order' => 25,
    'modules' => [
        'customers' => [
            'name' => 'Clientes',
            'icon' => 'fas fa-user-tie',
            'description' => 'Gestión de clientes',
            'actions' => [
                'view' => 'Ver clientes',
                'create' => 'Crear clientes',
                'edit' => 'Editar clientes',
                'delete' => 'Eliminar clientes',
                'export' => 'Exportar clientes',
                'manage' => 'Gestión completa de clientes'
            ]
        ],
        'prospects' => [
            'name' => 'Prospectos',
            'icon' => 'fas fa-user-plus',
            'description' => 'Gestión de prospectos',
            'actions' => [
                'view' => 'Ver prospectos',
                'create' => 'Crear prospectos',
                'edit' => 'Editar prospectos',
                'delete' => 'Eliminar prospectos',
                'convert' => 'Convertir a clientes',
                'manage' => 'Gestión completa de prospectos'
            ]
        ]
    ]
];
