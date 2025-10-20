<?php

namespace Modules\FieldOperations\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\FieldOperations\Models\Installation;

class InstallationCancelled
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Installation $installation,
        public string $reason
    ) {
    }
}
