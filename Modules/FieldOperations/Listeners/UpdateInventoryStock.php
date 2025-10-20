<?php

namespace Modules\FieldOperations\Listeners;

use Modules\FieldOperations\Events\InstallationCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class UpdateInventoryStock implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(InstallationCompleted $event): void
    {
        $installation = $event->installation;

        // Update equipment stock
        foreach ($installation->installedEquipment as $installedEquipment) {
            $equipment = $installedEquipment->equipment;
            $equipment->decrement('current_stock');

            Log::info("Equipment stock updated", [
                'equipment_id' => $equipment->id,
                'new_stock' => $equipment->current_stock,
            ]);
        }

        // Update materials stock
        foreach ($installation->usedMaterials as $usedMaterial) {
            $material = $usedMaterial->material;
            $material->decrement('current_stock', $usedMaterial->quantity);

            Log::info("Material stock updated", [
                'material_id' => $material->id,
                'quantity_used' => $usedMaterial->quantity,
                'new_stock' => $material->current_stock,
            ]);
        }
    }
}
