<?php

return [
    'name' => 'Contratos',
    'icon' => 'fas fa-file-signature',
    'description' => 'Gestión de contratos, instalaciones y SLAs',
    'group' => 'operations',
    'order' => 30,
    'modules' => [
        'contracts' => [
            'name' => 'Contratos',
            'icon' => 'fas fa-file-contract',
            'description' => 'Gestión de contratos de clientes',
            'actions' => [
                'view' => 'Ver contratos',
                'create' => 'Crear contratos',
                'edit' => 'Editar contratos',
                'delete' => 'Eliminar contratos',
                'renew' => 'Renovar contratos',
                'cancel' => 'Cancelar contratos',
                'approve' => 'Aprobar contratos',
                'manage' => 'Gestión completa'
            ]
        ],
        'installations' => [
            'name' => 'Instalaciones',
            'icon' => 'fas fa-tools',
            'description' => 'Programación de instalaciones',
            'actions' => [
                'view' => 'Ver instalaciones',
                'create' => 'Programar instalaciones',
                'edit' => 'Editar instalaciones',
                'delete' => 'Eliminar instalaciones',
                'complete' => 'Completar instalaciones',
                'cancel' => 'Cancelar instalaciones',
                'assign' => 'Asignar técnicos',
                'manage' => 'Gestión completa'
            ]
        ],
        'routes' => [
            'name' => 'Rutas de Instalación',
            'icon' => 'fas fa-route',
            'description' => 'Gestión de rutas de instalación',
            'actions' => [
                'view' => 'Ver rutas',
                'create' => 'Crear rutas',
                'edit' => 'Editar rutas',
                'delete' => 'Eliminar rutas',
                'manage' => 'Gestión completa'
            ]
        ],
        'slas' => [
            'name' => 'Acuerdos de Nivel de Servicio',
            'icon' => 'fas fa-handshake',
            'description' => 'Gestión de SLAs',
            'actions' => [
                'view' => 'Ver SLAs',
                'create' => 'Crear SLAs',
                'edit' => 'Editar SLAs',
                'delete' => 'Eliminar SLAs',
                'manage' => 'Gestión completa'
            ]
        ]
    ]
];
