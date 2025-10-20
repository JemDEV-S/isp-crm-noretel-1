<?php

return [
    'name' => 'Infraestructura de Red',
    'icon' => 'fas fa-network-wired',
    'description' => 'Gestión de infraestructura de red',
    'group' => 'operations',
    'order' => 50,
    'modules' => [
        'network-infrastructure' => [
            'name' => 'Infraestructura de Red',
            'icon' => 'fas fa-project-diagram',
            'description' => 'Gestión de infraestructura de red',
            'actions' => [
                'view' => 'Ver infraestructura',
                'create' => 'Registrar infraestructura',
                'edit' => 'Editar infraestructura',
                'delete' => 'Eliminar infraestructura',
                'monitor' => 'Monitorear red',
                'manage' => 'Gestión completa'
            ]
        ],
        'nodes' => [
            'name' => 'Nodos de Red',
            'icon' => 'fas fa-sitemap',
            'description' => 'Gestión de nodos de red',
            'actions' => [
                'view' => 'Ver nodos',
                'create' => 'Crear nodos',
                'edit' => 'Editar nodos',
                'delete' => 'Eliminar nodos',
                'configure' => 'Configurar nodos',
                'manage' => 'Gestión completa'
            ]
        ]
    ]
];
