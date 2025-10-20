<?php

namespace Modules\Core\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Nwidart\Modules\Facades\Module;

class PermissionRegistryService
{
    protected $modules = [];

    /**
     * Descubrir y cargar permisos de todos los módulos
     */
    public function discoverPermissions(): array
    {
        // Cachear el descubrimiento de permisos por 1 hora
        return Cache::remember('permissions.discovery', 3600, function () {
            return $this->discoverFromConfigFiles();
        });
    }

    /**
     * Descubrir permisos desde archivos de configuración
     */
    protected function discoverFromConfigFiles(): array
    {
        $allPermissions = [];

        // Iterar sobre todos los módulos activos
        foreach (Module::allEnabled() as $module) {
            $moduleName = $module->getLowerName();

            // Buscar archivo de configuración de permisos
            $permissionsConfig = module_path($moduleName, 'Config/permissions.php');

            if (File::exists($permissionsConfig)) {
                $permissions = require $permissionsConfig;

                // Validar estructura del archivo
                if ($this->validatePermissionStructure($permissions)) {
                    $allPermissions[$moduleName] = $permissions;
                } else {
                    \Log::warning("Invalid permissions structure in module: {$moduleName}");
                }
            }
        }

        // Si no hay permisos descubiertos, usar fallback legacy
        if (empty($allPermissions)) {
            \Log::warning('No permissions.php files found. Consider creating them for each module.');
        }

        return $allPermissions;
    }

    /**
     * Validar estructura de permisos
     */
    protected function validatePermissionStructure(array $permissions): bool
    {
        // Verificar que tenga los campos requeridos
        if (!isset($permissions['name']) || !isset($permissions['modules'])) {
            return false;
        }

        // Verificar que modules sea un array
        if (!is_array($permissions['modules'])) {
            return false;
        }

        // Verificar que cada módulo tenga actions
        foreach ($permissions['modules'] as $module => $config) {
            if (!isset($config['actions']) || !is_array($config['actions'])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Obtener permisos de un módulo específico
     */
    public function getModulePermissions(string $module): array
    {
        $all = $this->discoverPermissions();
        return $all[$module] ?? [];
    }

    /**
     * Validar si un permiso existe
     */
    public function permissionExists(string $module, string $action): bool
    {
        $permissions = $this->getModulePermissions($module);

        if (empty($permissions)) {
            return false;
        }

        // Buscar en todos los submódulos
        foreach ($permissions['modules'] as $subModule => $config) {
            if (isset($config['actions'][$action])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Obtener todos los permisos disponibles en formato plano
     */
    public function getAllPermissionsFlat(): array
    {
        $allPermissions = $this->discoverPermissions();
        $flat = [];

        foreach ($allPermissions as $moduleName => $moduleConfig) {
            foreach ($moduleConfig['modules'] as $subModule => $subModuleConfig) {
                foreach ($subModuleConfig['actions'] as $action => $description) {
                    $flat[] = [
                        'module' => $subModule,
                        'action' => $action,
                        'description' => $description,
                        'parent_module' => $moduleName,
                    ];
                }
            }
        }

        return $flat;
    }

    /**
     * Limpiar caché de permisos
     */
    public function clearCache(): void
    {
        Cache::forget('permissions.discovery');
    }

    /**
     * Obtener módulos agrupados por categoría
     */
    public function getGroupedModules(): array
    {
        $allPermissions = $this->discoverPermissions();
        $grouped = [];

        foreach ($allPermissions as $moduleName => $moduleConfig) {
            $group = $moduleConfig['group'] ?? 'other';
            $order = $moduleConfig['order'] ?? 999;

            if (!isset($grouped[$group])) {
                $grouped[$group] = [];
            }

            $grouped[$group][] = array_merge(
                ['key' => $moduleName],
                $moduleConfig,
                ['order' => $order]
            );
        }

        // Ordenar cada grupo por el campo order
        foreach ($grouped as $group => $modules) {
            usort($grouped[$group], function ($a, $b) {
                return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
            });
        }

        return $grouped;
    }

    /**
     * Sincronizar permisos descubiertos con la base de datos
     * (Útil para comandos artisan)
     */
    public function syncToDatabase(): array
    {
        $discovered = $this->getAllPermissionsFlat();
        $synced = ['created' => 0, 'existing' => 0, 'errors' => []];

        foreach ($discovered as $permission) {
            try {
                // Aquí podrías crear lógica para sincronizar con una tabla de permisos
                // Por ahora solo retornamos la info
                $synced['existing']++;
            } catch (\Exception $e) {
                $synced['errors'][] = [
                    'permission' => $permission,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $synced;
    }
}
