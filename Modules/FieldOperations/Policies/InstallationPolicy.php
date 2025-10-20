<?php

namespace Modules\FieldOperations\Policies;

use App\Models\User;
use Modules\FieldOperations\Models\Installation;

class InstallationPolicy
{
    /**
     * Determine if the user can view any installations.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_installations');
    }

    /**
     * Determine if the user can view the installation.
     */
    public function view(User $user, Installation $installation): bool
    {
        // Technicians can only view their own installations
        if ($user->employee_id === $installation->technician_id) {
            return true;
        }

        return $user->can('view_installations');
    }

    /**
     * Determine if the user can create installations.
     */
    public function create(User $user): bool
    {
        return $user->can('create_installations');
    }

    /**
     * Determine if the user can update the installation.
     */
    public function update(User $user, Installation $installation): bool
    {
        // Technicians can only update their own installations
        if ($user->employee_id === $installation->technician_id) {
            return true;
        }

        return $user->can('update_installations');
    }

    /**
     * Determine if the user can delete the installation.
     */
    public function delete(User $user, Installation $installation): bool
    {
        // Only administrators can delete installations
        return $user->can('delete_installations');
    }

    /**
     * Determine if the user can complete the installation.
     */
    public function complete(User $user, Installation $installation): bool
    {
        // Only the assigned technician can complete the installation
        if ($user->employee_id === $installation->technician_id) {
            return true;
        }

        return $user->can('complete_installations');
    }

    /**
     * Determine if the user can start the installation.
     */
    public function start(User $user, Installation $installation): bool
    {
        // Only the assigned technician can start the installation
        if ($user->employee_id === $installation->technician_id) {
            return true;
        }

        return $user->can('start_installations');
    }

    /**
     * Determine if the user can cancel the installation.
     */
    public function cancel(User $user, Installation $installation): bool
    {
        return $user->can('cancel_installations');
    }

    /**
     * Determine if the user can reschedule the installation.
     */
    public function reschedule(User $user, Installation $installation): bool
    {
        return $user->can('reschedule_installations');
    }
}
