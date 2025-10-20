<?php

namespace Modules\Core\Http\ViewComposers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Modules\Core\Services\PermissionRegistryService;

class NavigationComposer
{
    protected $permissionRegistry;

    public function __construct(PermissionRegistryService $permissionRegistry)
    {
        $this->permissionRegistry = $permissionRegistry;
    }

    public function compose(View $view)
    {
        $user = Auth::user();

        if (!$user) {
            $view->with('navigation', []);
            return;
        }

        $allModules = $this->permissionRegistry->discoverPermissions();
        $navigation = [];

        foreach ($allModules as $moduleName => $moduleConfig) {
            $moduleItems = [];

            foreach ($moduleConfig['modules'] as $subModule => $subModuleConfig) {
                // Verificar si el usuario puede ver este submódulo
                if ($user->canViewModule($subModule)) {
                    $moduleItems[] = [
                        'name' => $subModuleConfig['name'],
                        'route' => $this->getModuleRoute($moduleName, $subModule),
                        'icon' => $subModuleConfig['icon'] ?? 'fas fa-circle',
                        'active_pattern' => "{$moduleName}.{$subModule}.*"
                    ];
                }
            }

            if (!empty($moduleItems)) {
                $navigation[$moduleName] = [
                    'name' => $moduleConfig['name'],
                    'icon' => $moduleConfig['icon'],
                    'group' => $moduleConfig['group'] ?? 'other',
                    'order' => $moduleConfig['order'] ?? 999,
                    'items' => $moduleItems
                ];
            }
        }

        // Ordenar navegación por orden
        uasort($navigation, function ($a, $b) {
            return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
        });

        // Agrupar por categoría
        $groupedNavigation = $this->groupNavigation($navigation);

        $view->with('navigation', $groupedNavigation);
    }

    /**
     * Agrupar navegación por categorías
     */
    protected function groupNavigation(array $navigation): array
    {
        $grouped = [
            'core' => [],
            'billing' => [],
            'operations' => [],
            'other' => []
        ];

        foreach ($navigation as $moduleName => $module) {
            $group = $module['group'] ?? 'other';
            if (!isset($grouped[$group])) {
                $grouped[$group] = [];
            }
            $grouped[$group][$moduleName] = $module;
        }

        // Remover grupos vacíos
        return array_filter($grouped, function($items) {
            return !empty($items);
        });
    }

    /**
     * Obtener la ruta del módulo
     */
    protected function getModuleRoute(string $moduleName, string $subModule): string
    {
        // Mapeo de rutas especiales
        $routeMap = [
            'core' => [
                'users' => 'core.users.index',
                'roles' => 'core.roles.index',
                'audit' => 'core.audit.index',
                'configuration' => 'core.config.index',
                'security' => 'core.security.index',
                'workflows' => 'core.workflows.index',
            ],
            'billing' => [
                'billing' => 'billing.dashboard',
                'invoices' => 'billing.invoices.index',
                'payments' => 'billing.payments.index',
                'credit-notes' => 'billing.credit-notes.index',
            ],
            'contract' => [
                'contracts' => 'contract.contracts.index',
                'installations' => 'contract.installations.index',
                'routes' => 'contract.routes.index',
                'slas' => 'contract.slas.index',
            ],
            'customer' => [
                'customers' => 'customer.customers.index',
                'prospects' => 'customer.prospects.index',
            ],
            'services' => [
                'services' => 'services.services.index',
                'plans' => 'services.plans.index',
                'promotions' => 'services.promotions.index',
                'additional-services' => 'services.additional-services.index',
            ],
            'fieldoperations' => [
                'field-operations' => 'fieldoperations.index',
                'work-orders' => 'fieldoperations.work-orders.index',
            ],
            'inventory' => [
                'inventory' => 'inventory.index',
                'equipment' => 'inventory.equipment.index',
            ],
            'networkinfrastructure' => [
                'network-infrastructure' => 'networkinfrastructure.index',
                'nodes' => 'networkinfrastructure.nodes.index',
            ],
        ];

        // Buscar ruta específica
        if (isset($routeMap[$moduleName][$subModule])) {
            return $routeMap[$moduleName][$subModule];
        }

        // Generar ruta por convención
        return "{$moduleName}.{$subModule}.index";
    }
}
