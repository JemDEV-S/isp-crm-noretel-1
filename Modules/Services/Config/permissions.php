<?php

return [
    'name' => 'Servicios',
    'icon' => 'fas fa-cogs',
    'description' => 'Gestión de servicios y planes',
    'group' => 'operations',
    'order' => 35,
    'modules' => [
        'services' => [
            'name' => 'Servicios',
            'icon' => 'fas fa-server',
            'description' => 'Gestión de servicios',
            'actions' => [
                'view' => 'Ver servicios',
                'create' => 'Crear servicios',
                'edit' => 'Editar servicios',
                'delete' => 'Eliminar servicios',
                'activate' => 'Activar/desactivar servicios',
                'manage' => 'Gestión completa de servicios'
            ]
        ],
        'plans' => [
            'name' => 'Planes',
            'icon' => 'fas fa-list',
            'description' => 'Gestión de planes de servicio',
            'actions' => [
                'view' => 'Ver planes',
                'create' => 'Crear planes',
                'edit' => 'Editar planes',
                'delete' => 'Eliminar planes',
                'activate' => 'Activar/desactivar planes',
                'manage' => 'Gestión completa de planes'
            ]
        ],
        'promotions' => [
            'name' => 'Promociones',
            'icon' => 'fas fa-tags',
            'description' => 'Gestión de promociones',
            'actions' => [
                'view' => 'Ver promociones',
                'create' => 'Crear promociones',
                'edit' => 'Editar promociones',
                'delete' => 'Eliminar promociones',
                'activate' => 'Activar/desactivar promociones',
                'manage' => 'Gestión completa de promociones'
            ]
        ],
        'additional-services' => [
            'name' => 'Servicios Adicionales',
            'icon' => 'fas fa-plus-circle',
            'description' => 'Gestión de servicios adicionales',
            'actions' => [
                'view' => 'Ver servicios adicionales',
                'create' => 'Crear servicios adicionales',
                'edit' => 'Editar servicios adicionales',
                'delete' => 'Eliminar servicios adicionales',
                'manage' => 'Gestión completa'
            ]
        ]
    ]
];
