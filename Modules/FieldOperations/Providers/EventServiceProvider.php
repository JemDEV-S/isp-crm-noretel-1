<?php

namespace Modules\FieldOperations\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\FieldOperations\Events\InstallationCreated;
use Modules\FieldOperations\Events\InstallationCompleted;
use Modules\FieldOperations\Events\InstallationStarted;
use Modules\FieldOperations\Events\InstallationCancelled;
use Modules\FieldOperations\Listeners\NotifyTechnicianOfNewInstallation;
use Modules\FieldOperations\Listeners\UpdateContractStatus;
use Modules\FieldOperations\Listeners\NotifyCustomerOfCompletedInstallation;
use Modules\FieldOperations\Listeners\UpdateInventoryStock;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     */
    protected $listen = [
        InstallationCreated::class => [
            NotifyTechnicianOfNewInstallation::class,
        ],
        InstallationCompleted::class => [
            UpdateContractStatus::class,
            NotifyCustomerOfCompletedInstallation::class,
            UpdateInventoryStock::class,
        ],
        InstallationStarted::class => [
            // Add listeners for when installation starts
        ],
        InstallationCancelled::class => [
            // Add listeners for when installation is cancelled
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();
    }
}
