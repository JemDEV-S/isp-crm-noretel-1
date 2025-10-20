<?php

return [
    'name' => 'Administración',
    'icon' => 'fas fa-cog',
    'description' => 'Módulo de administración del sistema',
    'group' => 'core',
    'order' => 10,
    'modules' => [
        'users' => [
            'name' => 'Usuarios',
            'icon' => 'fas fa-users',
            'description' => 'Gestión de usuarios del sistema',
            'actions' => [
                'view' => 'Ver usuarios',
                'create' => 'Crear usuarios',
                'edit' => 'Editar usuarios',
                'delete' => 'Eliminar usuarios',
                'activate' => 'Activar/desactivar usuarios',
                'reset-password' => 'Resetear contraseñas',
                'assign-roles' => 'Asignar roles a usuarios',
                'manage' => 'Gestión completa de usuarios'
            ]
        ],
        'roles' => [
            'name' => 'Roles',
            'icon' => 'fas fa-user-tag',
            'description' => 'Gestión de roles y permisos',
            'actions' => [
                'view' => 'Ver roles',
                'create' => 'Crear roles',
                'edit' => 'Editar roles',
                'delete' => 'Eliminar roles',
                'assign' => 'Asignar roles a usuarios',
                'manage' => 'Gestión completa de roles'
            ]
        ],
        'audit' => [
            'name' => 'Auditoría',
            'icon' => 'fas fa-history',
            'description' => 'Registro de auditoría del sistema',
            'actions' => [
                'view' => 'Ver logs de auditoría',
                'export' => 'Exportar logs de auditoría',
                'manage' => 'Gestión completa de auditoría'
            ]
        ],
        'configuration' => [
            'name' => 'Configuración',
            'icon' => 'fas fa-sliders-h',
            'description' => 'Configuración del sistema',
            'actions' => [
                'view' => 'Ver configuración',
                'edit' => 'Editar configuración',
                'import' => 'Importar configuraciones',
                'export' => 'Exportar configuraciones',
                'manage' => 'Gestión completa de configuración'
            ]
        ],
        'security' => [
            'name' => 'Seguridad',
            'icon' => 'fas fa-shield-alt',
            'description' => 'Políticas de seguridad',
            'actions' => [
                'view' => 'Ver políticas de seguridad',
                'edit' => 'Editar políticas de seguridad',
                'activate' => 'Activar políticas de seguridad',
                'manage' => 'Gestión completa de seguridad'
            ]
        ],
        'workflows' => [
            'name' => 'Flujos de Trabajo',
            'icon' => 'fas fa-project-diagram',
            'description' => 'Gestión de flujos de trabajo',
            'actions' => [
                'view' => 'Ver flujos de trabajo',
                'create' => 'Crear flujos de trabajo',
                'edit' => 'Editar flujos de trabajo',
                'delete' => 'Eliminar flujos de trabajo',
                'execute' => 'Ejecutar transiciones',
                'manage' => 'Gestión completa de flujos'
            ]
        ]
    ]
];
