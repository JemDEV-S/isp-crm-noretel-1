<?php

namespace Modules\FieldOperations\Listeners;

use Modules\FieldOperations\Events\InstallationCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyCustomerOfCompletedInstallation implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(InstallationCompleted $event): void
    {
        $installation = $event->installation;
        $customer = $installation->contract->customer;

        // Send notification to customer about completed installation
        Log::info("Installation completed, notifying customer", [
            'installation_id' => $installation->id,
            'customer_id' => $customer->id,
            'completed_date' => $installation->completed_date,
        ]);

        // Example: Send notification (you need to implement this)
        // $customer->notify(new InstallationCompletedNotification($installation));
    }
}
