<?php

namespace Modules\FieldOperations\Listeners;

use Modules\FieldOperations\Events\InstallationCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyTechnicianOfNewInstallation implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(InstallationCreated $event): void
    {
        $installation = $event->installation;
        $technician = $installation->technician;

        // Here you would implement the notification logic
        // For example: sending email, SMS, or push notification

        Log::info("New installation assigned to technician", [
            'installation_id' => $installation->id,
            'technician_id' => $technician->id,
            'scheduled_date' => $installation->scheduled_date,
        ]);

        // Example: Send notification (you need to implement this)
        // $technician->notify(new NewInstallationAssigned($installation));
    }
}
