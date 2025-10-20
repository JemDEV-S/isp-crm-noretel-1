'<?php

return [
    'name' => 'Facturación',
    'icon' => 'fas fa-file-invoice-dollar',
    'description' => 'Gestión de facturación, pagos y notas de crédito',
    'group' => 'billing',
    'order' => 20,
    'modules' => [
        'billing' => [
            'name' => 'Facturación General',
            'icon' => 'fas fa-file-invoice',
            'description' => 'Panel de facturación',
            'actions' => [
                'view' => 'Ver panel de facturación',
                'reports' => 'Ver reportes financieros',
                'manage' => 'Gestión completa de facturación'
            ]
        ],
        'invoices' => [
            'name' => 'Facturas',
            'icon' => 'fas fa-file-invoice',
            'description' => 'Gestión de facturas',
            'actions' => [
                'view' => 'Ver facturas',
                'create' => 'Crear facturas',
                'edit' => 'Editar facturas',
                'delete' => 'Eliminar facturas',
                'void' => 'Anular facturas',
                'email' => 'Enviar facturas por correo',
                'export' => 'Exportar facturas',
                'manage' => 'Gestión completa de facturas'
            ]
        ],
        'payments' => [
            'name' => 'Pagos',
            'icon' => 'fas fa-money-bill-wave',
            'description' => 'Gestión de pagos',
            'actions' => [
                'view' => 'Ver pagos',
                'create' => 'Registrar pagos',
                'edit' => 'Editar pagos',
                'delete' => 'Eliminar pagos',
                'void' => 'Anular pagos',
                'apply' => 'Aplicar pagos a facturas',
                'manage' => 'Gestión completa de pagos'
            ]
        ],
        'credit-notes' => [
            'name' => 'Notas de Crédito',
            'icon' => 'fas fa-file-invoice',
            'description' => 'Gestión de notas de crédito',
            'actions' => [
                'view' => 'Ver notas de crédito',
                'create' => 'Crear notas de crédito',
                'edit' => 'Editar notas de crédito',
                'delete' => 'Eliminar notas de crédito',
                'apply' => 'Aplicar notas de crédito',
                'manage' => 'Gestión completa'
            ]
        ]
    ]
];
