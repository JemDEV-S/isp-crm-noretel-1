<?php

namespace Modules\FieldOperations\Listeners;

use Modules\FieldOperations\Events\InstallationCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class UpdateContractStatus implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(InstallationCompleted $event): void
    {
        $installation = $event->installation;
        $contract = $installation->contract;

        // Update contract status to active after installation is completed
        if ($contract) {
            $contract->update([
                'status' => 'active',
            ]);

            Log::info("Contract activated after installation completion", [
                'contract_id' => $contract->id,
                'installation_id' => $installation->id,
            ]);
        }
    }
}
